<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\Realtime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Members of a group chat: see them, add people, remove people, leave.
 * Only plain "group" chats: General is everyone, direct and Notes have fixed members.
 * The creator, the group's own admins (a member can be made one) and site admins can add, remove, rename and
 * delete; anyone in it can leave.
 */
class GroupMemberController extends Controller
{
    private function group(Request $request, int $id, bool $mustBeMember = true): Conversation
    {
        $conv = Conversation::with('members')->findOrFail($id);
        abort_unless($conv->type === 'group', 404);
        if ($mustBeMember) abort_unless($conv->members->contains('id', $request->user()->id), 403);
        return $conv;
    }

    private function canManage(Request $request, Conversation $conv): bool
    {
        $u = $request->user();
        return $u->isAdmin() || (int) $conv->created_by === (int) $u->id || in_array($u->id, $this->groupAdminIds($conv), true);
    }

    /** Members made admin of this one group (the creator is always one too, see canManage). */
    private function groupAdminIds(Conversation $conv): array
    {
        return DB::table('conversation_members')->where('conversation_id', $conv->id)->where('is_admin', true)->pluck('user_id')->map(fn ($i) => (int) $i)->all();
    }

    /** A line in the group saying what happened, so everybody in it sees it. */
    private function say(Conversation $conv, User $by, string $text): Message
    {
        $msg = Message::create(['conversation_id' => $conv->id, 'user_id' => $by->id, 'content' => $text]);
        return $msg;
    }

    private function tell(Conversation $conv, array $extraAudience, Message $msg, User $by): void
    {
        $ids = array_values(array_unique(array_merge($conv->fresh('members')->audienceIds(), $extraAudience)));
        Realtime::publishToUsers($ids, 'chat.changed', ['c' => $conv->id, 'k' => 'new', 'm' => $msg->id, 'by' => $by->id]);
    }

    public function index(Request $request, int $id): JsonResponse
    {
        $conv = $this->group($request, $id);
        $manage = $this->canManage($request, $conv);
        $memberIds = $conv->members->pluck('id')->all();
        $admins = $this->groupAdminIds($conv);

        $out = [
            'canManage'  => $manage,
            'me'         => $request->user()->id,
            'members'    => $conv->members->sortBy('name')->values()->map(fn ($u) => [
                'id' => $u->id, 'name' => $u->name, 'avatar' => $u->avatar_url, 'position' => $u->position,
                'creator' => (int) $conv->created_by === (int) $u->id,
                'admin'   => (int) $conv->created_by === (int) $u->id || in_array((int) $u->id, $admins, true),
            ]),
            'candidates' => [],
        ];
        if ($manage) {
            $out['candidates'] = User::where('is_active', true)->whereNotIn('id', $memberIds)->orderBy('name')->get()
                ->map(fn ($u) => ['id' => $u->id, 'name' => $u->name, 'avatar' => $u->avatar_url, 'position' => $u->position])->values();
        }
        return response()->json($out);
    }

    public function add(Request $request, int $id): JsonResponse
    {
        $conv = $this->group($request, $id);
        abort_unless($this->canManage($request, $conv), 403);
        $data = $request->validate(['user_ids' => 'required|array|min:1|max:100', 'user_ids.*' => 'integer']);

        $have = $conv->members->pluck('id')->all();
        $people = User::where('is_active', true)->whereIn('id', $data['user_ids'])->whereNotIn('id', $have)->get();
        if ($people->isEmpty()) return response()->json(['error' => 'Nobody to add.'], 422);

        $conv->members()->attach($people->pluck('id')->all());
        $me = $request->user();
        $names = $people->pluck('name')->all();
        $msg = $this->say($conv, $me, $me->name . ' added ' . (count($names) > 2 ? $names[0] . ' and ' . (count($names) - 1) . ' others' : implode(' and ', $names)) . ' to the group.');
        $this->tell($conv, [], $msg, $me);

        return response()->json(['ok' => true, 'added' => $people->pluck('id')]);
    }

    public function rename(Request $request, int $id): JsonResponse
    {
        $conv = $this->group($request, $id);
        abort_unless($this->canManage($request, $conv), 403);
        $name = trim((string) $request->validate(['name' => 'required|string|max:255'])['name']);
        if ($name === '') return response()->json(['error' => 'Give the group a name.'], 422);
        if ($name === $conv->name) return response()->json(['ok' => true, 'name' => $name]);

        $old = $conv->name;
        $conv->update(['name' => $name]);
        $me = $request->user();
        $msg = $this->say($conv, $me, $me->name . ' renamed the group from "' . $old . '" to "' . $name . '".');
        $this->tell($conv, [], $msg, $me);

        return response()->json(['ok' => true, 'name' => $name]);
    }

    /** Delete the whole group and everything said in it, for everybody (managers only). */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $conv = $this->group($request, $id);
        abort_unless($this->canManage($request, $conv), 403);
        $ids = $conv->audienceIds();
        $conv->delete();       // members and messages go with it (foreign keys cascade), calls just lose the link
        Realtime::publishToUsers($ids, 'chat.changed', ['c' => $id, 'k' => 'new', 'm' => 0, 'by' => $request->user()->id]);

        return response()->json(['ok' => true]);
    }

    /** Make a member an admin of this group, or take it away again. */
    public function admin(Request $request, int $id, int $userId): JsonResponse
    {
        $conv = $this->group($request, $id);
        abort_unless($this->canManage($request, $conv), 403);
        $target = $conv->members->firstWhere('id', $userId);
        abort_unless($target, 404);
        abort_if((int) $conv->created_by === (int) $userId, 422, 'The person who made the group is always an admin.');
        abort_if((int) $userId === (int) $request->user()->id, 422, 'You cannot change your own admin status.');
        $make = $request->boolean('admin');

        DB::table('conversation_members')->where('conversation_id', $conv->id)->where('user_id', $userId)->update(['is_admin' => $make]);
        $me = $request->user();
        $msg = $this->say($conv, $me, $make ? $me->name . ' made ' . $target->name . ' an admin of the group.' : $me->name . ' removed ' . $target->name . ' as admin of the group.');
        $this->tell($conv, [], $msg, $me);

        return response()->json(['ok' => true, 'admin' => $make]);
    }

    /** Remove someone (managers), or leave yourself (anyone in the group). */
    public function remove(Request $request, int $id, int $userId): JsonResponse
    {
        $conv = $this->group($request, $id);
        $me = $request->user();
        $self = (int) $userId === (int) $me->id;
        abort_unless($self || $this->canManage($request, $conv), 403);
        $target = $conv->members->firstWhere('id', $userId);
        abort_unless($target, 404);
        // the person who made the group can only be removed by a site admin (they can still leave themselves)
        abort_if(!$self && (int) $conv->created_by === (int) $userId && !$me->isAdmin(), 403);

        $conv->members()->detach($userId);
        $text = $self ? $me->name . ' left the group.' : $me->name . ' removed ' . $target->name . ' from the group.';
        // said by someone still in the group, so it shows up for them
        $msg = $self ? null : $this->say($conv, $me, $text);
        if ($self) {
            $rest = $conv->fresh('members')->members->first();
            if ($rest) $msg = $this->say($conv, $rest, $text);
        }
        if ($msg) $this->tell($conv, [$userId], $msg, $me);
        else Realtime::publishToUsers([$userId], 'chat.changed', ['c' => $conv->id, 'k' => 'new', 'm' => 0, 'by' => $me->id]);

        return response()->json(['ok' => true]);
    }
}
