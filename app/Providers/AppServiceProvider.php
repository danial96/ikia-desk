<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // The app polls a little and the chat is chatty: generous, but still a ceiling. Keyed per phone (its token), else per address.
        RateLimiter::for('mobile', fn (Request $request) => Limit::perMinute(300)->by(
            $request->bearerToken() ? 'tok:' . sha1($request->bearerToken()) : 'ip:' . $request->ip()
        ));

        // A new password signs every phone out (the website's other sessions are already handled by Laravel).
        User::updated(function (User $user) {
            if ($user->wasChanged('password')) $user->apiTokens()->delete();
            // Bust short-lived employee caches so the mention dropdown / rail reflect the change promptly.
            if ($user->wasChanged(['name', 'avatar', 'is_active', 'position', 'first_name', 'last_name', 'role', 'permissions'])) {
                Cache::forget('active_employees_full_list');
                Cache::forget('active_employees_list');
                Cache::forget('owner_candidate_ids');
            }
        });

        User::created(function () {
            Cache::forget('active_employees_full_list');
            Cache::forget('active_employees_list');
            Cache::forget('owner_candidate_ids');
        });

        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $uid = Auth::id();
                // Cache per-user for 30 s. The JS rail already re-polls online status every 30 s
                // independently, so a 30 s stale on the initial HTML render is imperceptible.
                $view->with('onlineUsers', Cache::remember('team_rail_' . $uid, 30, fn () => $this->teamRail($uid)));
            }
        });
    }

    /**
     * The avatar rail on the right: every active colleague, people you chatted with most recently first.
     *
     * This runs on EVERY page. It used to aggregate MAX(created_at) over the whole messages table to find
     * "last message per conversation" (~330ms on production, on every single navigation). Now it only touches
     * the handful of direct conversations you are in, and finds each one's newest message through the (conversation_id, deleted_at, id) index.
     */
    private function teamRail(int $me)
    {
        // my direct conversations -> who is on the other side
        $others = DB::table('conversation_members as mine')
            ->join('conversations as c', function ($j) {
                $j->on('c.id', '=', 'mine.conversation_id')->where('c.type', 'direct');
            })
            ->join('conversation_members as theirs', function ($j) use ($me) {
                $j->on('theirs.conversation_id', '=', 'mine.conversation_id')->where('theirs.user_id', '!=', $me);
            })
            ->where('mine.user_id', $me)
            ->pluck('theirs.user_id', 'mine.conversation_id');           // conversation_id => other user id

        $lastByUser = [];
        if ($others->isNotEmpty()) {
            // NB whereIntegerInRaw, not whereIn: with ids sent as bound parameters MySQL planned this GROUP BY
            // badly and read every message in these conversations (~260ms, measured on production); with the
            // ids written into the SQL it uses the (conversation_id, deleted_at, id) index (~2ms).
            $newestIds = DB::table('messages')
                ->whereIntegerInRaw('conversation_id', $others->keys()->map(fn ($k) => (int) $k)->all())
                ->whereNull('deleted_at')
                ->groupBy('conversation_id')
                ->selectRaw('MAX(id) as id')
                ->pluck('id')->map(fn ($i) => (int) $i)->all();

            foreach (DB::table('messages')->whereIntegerInRaw('id', $newestIds)->get(['conversation_id', 'created_at']) as $m) {
                $uid = $others[$m->conversation_id] ?? null;
                if ($uid && (!isset($lastByUser[$uid]) || $m->created_at > $lastByUser[$uid])) $lastByUser[$uid] = $m->created_at;
            }
        }

        // Only the columns the rail actually needs — was get() (all columns including password, permissions JSON, etc.)
        return User::where('is_active', true)
            ->where('id', '!=', $me)
            ->get(['id', 'name', 'avatar', 'last_seen_at'])
            ->map(function ($u) use ($lastByUser) {
                return (object) [
                    'id'         => $u->id,
                    'name'       => $u->name,
                    'avatar_url' => $u->avatar_url,
                    'is_online'  => $u->last_seen_at && \Carbon\Carbon::parse($u->last_seen_at)->diffInMinutes(now()) < 5,
                    'last_msg_at'=> $lastByUser[$u->id] ?? null,
                ];
            })
            ->sort(function ($a, $b) {
                // people with a chat first, newest conversation on top; the rest alphabetically
                if (($a->last_msg_at === null) !== ($b->last_msg_at === null)) return $a->last_msg_at === null ? 1 : -1;
                if ($a->last_msg_at !== $b->last_msg_at) return strcmp((string) $b->last_msg_at, (string) $a->last_msg_at);
                return strcasecmp((string) $a->name, (string) $b->name);
            })
            ->values();
    }
}
