<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Support\Tz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    /**
     * "In Progress" in the filters means active work, so it also covers New (not yet started)
     * and Pending (Bitrix's "Pending" = accepted, not yet started) and Reviewing — otherwise
     * those tasks would vanish from the default view. Every other status filters exactly.
     */
    public static function expandStatuses(array $statuses): array
    {
        return in_array('in_progress', $statuses, true)
            ? array_values(array_unique(array_merge($statuses, ['new', 'pending', 'reviewing'])))
            : $statuses;
    }

    /** How many completed tasks the kanban loads per page (initial + each "Load more"). */
    private const KANBAN_COMPLETED_PAGE = 50;

    /**
     * Base query for kanban cards: eager loads + visibility + the shared filters.
     * Used by kanban() and loadCompleted() so both stay in sync.
     */
    private function kanbanBaseQuery(Request $request)
    {
        $user   = Auth::user();
        $imgExts = ['jpg','jpeg','png','gif','webp','svg'];
        $query = Task::withCount(['files as task_files_count' => fn($q) => $q->where('is_task_attachment', true)])
            ->with(['project', 'assignee', 'creator', 'members:id,name',
            'coverFile' => fn($q) => $q->whereNotNull('disk_path')
                ->where('is_task_attachment', true)->where('size', '<=', 2 * 1024 * 1024) // never use a huge file as a card thumbnail
                ->where(function ($q2) use ($imgExts) {
                    $q2->whereIn('mime_type', ['image/jpeg','image/jpg','image/png','image/gif','image/webp','image/svg+xml'])
                       ->orWhere(function ($q3) use ($imgExts) {
                           foreach ($imgExts as $ext) { $q3->orWhere('name', 'like', "%.$ext"); }
                       });
                })->oldest(),
        ]);
        $query->visibleTo($user);
        if ($request->project_id)        $query->where('project_id', $request->project_id);
        $query->search($request->search);
        if ($request->filled('priority'))$query->where('priority', $request->priority);
        if ($request->filled('assignee_id')) $query->where('assigned_to', $request->assignee_id);
        return $query;
    }

    /** AJAX: next page of completed tasks for the kanban "Load more" button. */
    public function loadCompleted(Request $request)
    {
        $offset = max(0, (int) $request->query('offset', 0));
        $tasks  = $this->kanbanBaseQuery($request)
            ->where('status', 'completed')
            ->latest()
            ->offset($offset)
            ->limit(self::KANBAN_COMPLETED_PAGE)
            ->get();
        $total   = $this->kanbanBaseQuery($request)->where('status', 'completed')->count();
        $nextOff = $offset + $tasks->count();
        $html = view('tasks._kanban_col_body', [
            'tasks' => $tasks, 'colKey' => 'completed_more', 'completedTotal' => $total,
        ])->render();
        return response()->json([
            'html'    => $html,
            'hasMore' => $nextOff < $total,
            'offset'  => $nextOff,
            'total'   => $total,
        ]);
    }

    private function rememberTaskView($user, string $view): void
    {
        if ($user->task_view !== $view) $user->forceFill(['task_view' => $view])->save();
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // The layout choice is remembered per user (survives logging out and in)
        if ($request->has('view') && $request->view === 'list') {
            $this->rememberTaskView($user, 'list');
        }

        // Last chosen layout was Kanban and the user didn't explicitly ask for the list → open the board
        if ($user->task_view === 'kanban' && !$request->has('view')) {
            // ONE hop straight to the board with its default filter (each extra redirect is a full round trip,
            // ~200ms+ for people far from the server) — the board would otherwise redirect again to add it.
            $q = $request->query();
            if (!collect(['status', 'search', 'project_id', 'priority', 'assignee_id'])->contains(fn ($k) => array_key_exists($k, $q))) {
                $q = ['status' => 'in_progress'] + $q;
            }
            return redirect()->route('tasks.kanban', $q);
        }

        $view = 'list';

        // Default to in_progress when visiting with no filters
        $hasFilters = $request->hasAny(['status', 'search', 'project_id', 'priority', 'assignee_id', 'page']);
        if (!$hasFilters) {
            // keep whatever else was in the link (?task=ID from a notification, ?newtask=1…)
            return redirect()->route('tasks.index', ['status' => 'in_progress'] + $request->query());
        }

        $query = Task::with(['project', 'assignee', 'creator'])
            ->withCount(['files as task_files_count' => fn($q) => $q->where('is_task_attachment', true)]);
        if (!$user->canViewAllTasks()) {
            $query->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id)
                  ->orWhereHas('members', fn($m) => $m->where('user_id', $user->id))
                  ->orWhereHas('observers', fn($o) => $o->where('user_id', $user->id));
            });
        }

        $query->search($request->search);
        if ($request->project_id) {
            $query->where('project_id', $request->project_id);
        }
        if ($request->filled('status')) {
            $statuses = is_array($request->status) ? $request->status : [$request->status];
            $query->whereIn('status', self::expandStatuses($statuses));
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('assignee_id')) {
            $query->where('assigned_to', $request->assignee_id);
        }

        $tasks    = $query->orderByDesc('updated_at')->orderByDesc('id')->paginate(20)->withQueryString();   // "Active" = last activity first, like Bitrix
        $projects  = Cache::remember('all_projects_list', 120, fn() => Project::orderBy('name')->get(['id', 'name']));
        $employees = Cache::remember('active_employees_list', 120, fn() => User::where('is_active', true)->get(['id', 'name', 'avatar']));

        if ($request->ajax()) {
            $html = $tasks->map(fn($t) => view('tasks._task_row', ['task' => $t])->render())->implode('');
            return response()->json([
                'html'     => $html,
                'hasMore'  => $tasks->hasMorePages(),
                'nextPage' => $tasks->currentPage() + 1,
                'loaded'   => $tasks->count(),
                'total'    => $tasks->total(),
            ]);
        }

        return view('tasks.index', compact('tasks', 'projects', 'employees', 'view'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->canCreateTasks()) {
            abort(403, 'You do not have permission to create tasks.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id'  => 'nullable|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,medium,high,urgent',
            'status'      => 'nullable|in:new,pending,in_progress,reviewing,paused,completed',
            'deadline'    => 'nullable|date',
            'members'     => 'nullable|array',
            'members.*'   => 'exists:users,id',
            'observers'   => 'nullable|array',
            'observers.*' => 'exists:users,id',
        ]);

        $task = Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'project_id'  => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'priority'    => $request->priority,
            // The deadline picker only ever produces a naive wall-clock string, in the CREATING
            // user's own chosen timezone — convert to the app's canonical storage zone here so
            // every viewer's own display conversion later starts from the same true instant.
            'deadline'    => Tz::toApp($request->deadline),
            'status'      => $request->status ?? 'new',
            'created_by'  => Auth::id(),
        ]);

        if ($request->members) {
            $task->members()->attach($request->members);
        }

        if ($request->observers) {
            $task->observers()->attach($request->observers);
        }

        $task->logActivity(Auth::user(), 'created');

        $creator   = Auth::user();
        $notified  = [];

        if ($task->assigned_to) {
            Notification::notify([$task->assigned_to], $creator, 'task_assigned', $task,
                $creator->name . ' assigned you to "' . $task->title . '"');
            $notified[] = $task->assigned_to;
        }

        // Also notify members/observers added at creation time
        $task->load(['members', 'observers']);
        $others = collect()
            ->merge($task->members->pluck('id'))
            ->merge($task->observers->pluck('id'))
            ->filter()->unique()
            ->diff(array_merge($notified, [$creator->id]))
            ->values()->toArray();
        if (!empty($others)) {
            Notification::notify($others, $creator, 'task_assigned', $task,
                $creator->name . ' added you to task "' . $task->title . '"');
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'task' => ['id' => $task->id, 'title' => $task->title]]);
        }
        return back()->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $user = Auth::user();
        if (!Task::visibleTo($user)->whereKey($task->id)->exists()) {
            abort(403);
        }
        $task->load(['project', 'creator', 'assignee', 'members', 'observers', 'comments.user', 'activities.user']);
        $employees = User::where('is_active', true)->get();
        $projects = Project::all();
        return view('tasks.show', compact('task', 'employees', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $user = Auth::user();

        if ($request->has('status') && !$request->has('title')) {
            if (!$task->isMember($user)) {
                abort(403, 'You are not a member of this task.');
            }
            $validStatuses = ['new', 'pending', 'in_progress', 'reviewing', 'paused', 'completed'];
            if (!in_array($request->status, $validStatuses)) {
                abort(422, 'Invalid status value.');
            }
            $oldStatus = $task->status;
            $task->update(['status' => $request->status]);
            $task->logActivity($user, 'updated', 'status', $oldStatus, $request->status);
            $task->load(['members', 'observers']);
            $audience = $this->taskInterestedIds($task);
            Notification::notify($audience, $user, 'task_status', $task,
                $user->name . ' changed status to "' . $request->status . '" in "' . $task->title . '"');
            return back()->with('success', 'Task status updated.');
        }

        if (!$user->isSuperAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Only Super Admin or task creator can edit tasks.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id'  => 'nullable|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,medium,high,urgent',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:new,pending,in_progress,reviewing,paused,completed',
            'members'     => 'nullable|array',
        ]);

        // The deadline picker sends a naive wall-clock string in the EDITING user's own timezone —
        // convert it to the app's canonical storage zone up front so both the diff below and the
        // actual save use the same, correctly-converted value.
        $deadlineNew = $request->has('deadline') ? Tz::toApp($request->deadline) : null;

        $changes = [];
        foreach (['title', 'assigned_to', 'status', 'priority'] as $field) {
            if ($request->has($field) && $task->$field != $request->$field) {
                $changes[$field] = ['old' => $task->$field, 'new' => $request->$field];
            }
        }
        if ($request->has('deadline') && optional($task->deadline)->toDateTimeString() != optional($deadlineNew)->toDateTimeString()) {
            $changes['deadline'] = ['old' => $task->deadline, 'new' => $deadlineNew];
        }

        $updateData = $request->only('title', 'description', 'project_id', 'assigned_to', 'priority', 'status');
        if ($request->has('deadline')) $updateData['deadline'] = $deadlineNew;
        $task->update($updateData);

        if ($request->has('members')) {
            // The responsible person is NOT added to the participants for them: participants are exactly who was chosen.
            $task->members()->sync($request->members ?? []);
        }

        if ($request->has('observers')) {
            $task->observers()->sync($request->observers ?? []);
        }
        if (isset($changes['assigned_to'])) $this->keepOutgoingResponsibleAsObserver($task, $changes['assigned_to']['old']);

        foreach ($changes as $field => $vals) {
            $old = $vals['old'];
            $new = $vals['new'];
            if ($field === 'assigned_to') {
                $old = $old ? (User::find($old)?->name ?? $old) : null;
                $new = $new ? (User::find($new)?->name ?? $new) : null;
            }
            $task->logActivity($user, 'updated', $field, $old, $new);
        }

        // Notify all interested parties about what changed (one notification per save)
        if (!empty($changes)) {
            $task->load(['members', 'observers']);
            $audience = $this->taskInterestedIds($task);

            if (isset($changes['assigned_to'])) {
                $newId = (int) ($changes['assigned_to']['new'] ?? 0);
                if ($newId) {
                    Notification::notify([$newId], $user, 'task_assigned', $task,
                        $user->name . ' assigned you to "' . $task->title . '"');
                    $others = array_diff($audience, [$newId]);
                    if (!empty($others)) {
                        Notification::notify($others, $user, 'task_assigned', $task,
                            $user->name . ' assigned "' . $task->title . '" to ' . ($task->assignee?->name ?? 'someone'));
                    }
                } else {
                    Notification::notify($audience, $user, 'task_updated', $task,
                        $user->name . ' updated "' . $task->title . '"');
                }
            } elseif (isset($changes['status'])) {
                Notification::notify($audience, $user, 'task_status', $task,
                    $user->name . ' changed status to "' . $changes['status']['new'] . '" in "' . $task->title . '"');
            } else {
                Notification::notify($audience, $user, 'task_updated', $task,
                    $user->name . ' updated "' . $task->title . '"');
            }
        }

        $task->logActivity($user, 'edited_task', null, null, null);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Only the task owner or an admin can delete this task.');
        }

        $task->forceFill(['deleted_by' => $user->id])->save();   // remember who trashed it (soft delete)
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task moved to Trash.');
    }

    /** Trash: admins see every deleted task, everybody else only the ones they created. */
    public function trash(Request $request)
    {
        $user  = Auth::user();
        $query = Task::onlyTrashed()->with(['creator', 'assignee', 'project']);
        if (!$user->isAdmin()) $query->where('created_by', $user->id);
        if ($q = trim((string) $request->query('q', ''))) $query->where('title', 'like', '%' . $q . '%');

        $tasks    = $query->orderByDesc('deleted_at')->paginate(50)->withQueryString();
        $deleters = \App\Models\User::whereIn('id', $tasks->pluck('deleted_by')->filter()->unique())->pluck('name', 'id');
        return view('tasks.trash', compact('tasks', 'deleters'));
    }

    /** Permanent delete — only from the Trash, only the owner or an admin. Comments, files, checklists… go with it (FK cascade). */
    public function forceDestroy($id)
    {
        $user = Auth::user();
        $task = Task::onlyTrashed()->findOrFail($id);
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Only the task owner or an admin can delete this task permanently.');
        }
        $title = $task->title;
        $task->forceDelete();
        return redirect()->route('tasks.trash')->with('success', '"' . $title . '" deleted permanently.');
    }

    public function restore($id)
    {
        $user = Auth::user();
        $task = Task::onlyTrashed()->findOrFail($id);
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Only the task owner or an admin can restore this task.');
        }
        $task->restore();
        $task->forceFill(['deleted_by' => null])->save();
        return redirect()->route('tasks.trash')->with('success', '"' . $task->title . '" restored.');
    }

    /**
     * When the responsible person is changed, the one who was responsible stays on the task as an observer, so handing a
     * task to someone else doesn't make it vanish from them. Nothing is added when they are the new responsible, the
     * task's owner (who sees it anyway) or already an observer. Participants are never touched.
     */
    private function keepOutgoingResponsibleAsObserver(Task $task, $oldId): void
    {
        $oldId = (int) $oldId;
        if (!$oldId || $oldId === (int) $task->assigned_to || $oldId === (int) $task->created_by) return;
        $task->observers()->syncWithoutDetaching([$oldId]);
    }

    public function updateField(Request $request, Task $task)
    {
        $user  = Auth::user();
        $field = $request->field;
        $value = $request->value;

        $allowed = ['assigned_to', 'deadline', 'status', 'priority', 'project_id'];
        if (!in_array($field, $allowed)) {
            return response()->json(['success' => false, 'message' => 'Invalid field'], 422);
        }

        if ($field === 'status') {
            $canUpdateStatus = $user->isSuperAdmin()
                || $task->isMember($user)
                || $task->assigned_to === $user->id
                || $task->created_by === $user->id;
            if (!$canUpdateStatus) return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
        } else {
            // deadline/priority/assigned_to: Super Admin, creator, or the current assignee (matches
            // the kanban drag policy in move()) — plain participants/observers cannot. The assignee
            // can hand a task off to someone else, same as they can change its deadline/priority.
            // project_id (moving the task to a different project) stays creator/admin-only.
            $assigneeCanEdit = in_array($field, ['deadline', 'priority', 'assigned_to']);
            $canEdit = $user->isSuperAdmin()
                || $task->created_by === $user->id
                || ($assigneeCanEdit && $task->assigned_to === $user->id);
            if (!$canEdit) {
                return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
            }
        }

        $oldValue = $task->$field;
        // Same as store()/update(): the deadline picker sends a naive wall-clock string in the
        // ACTING user's own timezone, so convert to the app's canonical storage zone before saving.
        $newValue = $field === 'deadline' ? Tz::toApp($value) : ($value ?: null);
        $task->update([$field => $newValue]);
        if ($field === 'assigned_to') $this->keepOutgoingResponsibleAsObserver($task, $oldValue);
        $logOld = $oldValue;
        $logNew = $field === 'deadline' ? $newValue : ($value ?: null);
        if ($field === 'assigned_to') {
            $logOld = $logOld ? (User::find($logOld)?->name ?? $logOld) : null;
            $logNew = $logNew ? (User::find($logNew)?->name ?? $logNew) : null;
        }
        $task->logActivity($user, 'updated', $field, $logOld, $logNew);
        $task->load(['assignee', 'project', 'members', 'observers']);
        $audience = $this->taskInterestedIds($task);

        if ($field === 'assigned_to' && $value) {
            // New assignee gets a personal "assigned" message
            Notification::notify(
                [(int)$value], $user, 'task_assigned', $task,
                $user->name . ' assigned you to "' . $task->title . '"'
            );
            // Everyone else learns about the reassignment
            $others = array_diff($audience, [(int)$value]);
            if (!empty($others)) {
                Notification::notify(
                    $others, $user, 'task_assigned', $task,
                    $user->name . ' assigned "' . $task->title . '" to ' . ($task->assignee?->name ?? 'someone')
                );
            }
        } elseif ($field === 'status') {
            Notification::notify(
                $audience, $user, 'task_status', $task,
                $user->name . ' changed status to "' . $value . '" in "' . $task->title . '"'
            );
        } elseif (in_array($field, ['deadline', 'priority'])) {
            Notification::notify(
                $audience, $user, 'task_updated', $task,
                $user->name . ' updated ' . $field . ' of "' . $task->title . '"'
            );
        }

        return response()->json([
            'success'      => true,
            'assignee'     => $task->assignee ? ['id' => $task->assignee->id, 'name' => $task->assignee->name, 'avatar' => $task->assignee->avatar_url] : null,
            'deadline'     => $task->deadline ? Tz::forViewer($task->deadline, $user)->format('M d, Y H:i') : null,
            'deadline_raw' => $task->deadline ? Tz::forViewer($task->deadline, $user)->format('Y-m-d\TH:i') : null,
            'status'       => $task->status,
            'priority'     => $task->priority,
            'project'      => $task->project ? ['id' => $task->project->id, 'name' => $task->project->name] : null,
        ]);
    }

    public function toggleParticipant(Request $request, Task $task)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $task->created_by !== $user->id && $task->assigned_to !== $user->id) {
            return response()->json(['success' => false], 403);
        }
        $uid = (int) $request->user_id;
        $targetUser = User::find($uid);
        $targetName = $targetUser?->name ?? $uid;
        if ($task->members()->where('user_id', $uid)->exists()) {
            $task->members()->detach($uid);
            $action = 'removed';
            $task->logActivity($user, 'removed participant', null, null, $targetName);
        } else {
            $task->members()->attach($uid);
            $action = 'added';
            $task->logActivity($user, 'added participant', null, null, $targetName);
            Notification::notify([$uid], $user, 'task_participant', $task,
                $user->name . ' added you as participant in "' . $task->title . '"');
        }
        return response()->json(['success' => true, 'action' => $action]);
    }

    public function toggleObserver(Request $request, Task $task)
    {
        $user = Auth::user();
        $uid  = (int) $request->user_id;
        // Admin / owner / responsible manage observers. An observer may also take THEMSELVES off (never add anyone, themselves included).
        $manager = $user->isSuperAdmin() || $task->created_by === $user->id || $task->assigned_to === $user->id;
        $leaving = $uid === (int) $user->id && $task->observers()->where('user_id', $uid)->exists();
        if (!$manager && !$leaving) {
            return response()->json(['success' => false], 403);
        }
        $targetUser = User::find($uid);
        $targetName = $targetUser?->name ?? $uid;
        if ($task->observers()->where('user_id', $uid)->exists()) {
            $task->observers()->detach($uid);
            $action = 'removed';
            $task->logActivity($user, 'removed observer', null, null, $targetName);
        } else {
            $task->observers()->attach($uid);
            $action = 'added';
            $task->logActivity($user, 'added observer', null, null, $targetName);
            Notification::notify([$uid], $user, 'task_observer', $task,
                $user->name . ' added you as observer in "' . $task->title . '"');
        }
        // someone who just took themselves off may have no other way into the task: tell the page to close it
        $left = $action === 'removed' && $uid === (int) $user->id && !$task->fresh()->canBeOpenedBy($user);
        return response()->json(['success' => true, 'action' => $action, 'left' => $left]);
    }

    /**
     * Hand the task's ownership (created_by) to someone else. Only the current owner or a super admin may do it, and only to an
     * active person who is allowed to create tasks. Everything else on the task stays as it is; the outgoing owner stays on
     * as an observer (unless they are already the responsible person or a participant) so the task doesn't vanish from them.
     */
    public function changeOwner(Request $request, Task $task)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && (int) $task->created_by !== (int) $user->id) {
            return response()->json(['success' => false, 'message' => 'Only the task owner or a super admin can hand over ownership.'], 403);
        }
        $request->validate(['user_id' => 'required|integer|exists:users,id']);

        $new = User::findOrFail((int) $request->user_id);
        if (!$new->is_active || !$new->canCreateTasks()) {
            return response()->json(['success' => false, 'message' => $new->name . ' cannot own tasks (needs the create-tasks permission).'], 422);
        }
        $oldId = (int) $task->created_by;
        if ($oldId === (int) $new->id) {
            return response()->json(['success' => false, 'message' => $new->name . ' is already the owner.'], 422);
        }
        $old = $oldId ? User::find($oldId) : null;

        $task->update(['created_by' => $new->id]);
        $task->observers()->detach($new->id);          // the owner no longer needs an observer seat

        $addedObserver = false;
        if ($old
            && (int) $task->assigned_to !== (int) $old->id
            && !$task->members()->where('user_id', $old->id)->exists()
            && !$task->observers()->where('user_id', $old->id)->exists()) {
            $task->observers()->attach($old->id);
            $addedObserver = true;
        }

        $task->logActivity($user, 'changed owner', null, $old?->name, $new->name);
        if ($addedObserver) $task->logActivity($user, 'added observer', null, null, $old->name);

        Notification::notify([$new->id], $user, 'task_owner', $task,
            $user->name . ' made you the owner of "' . $task->title . '"');
        $others = array_diff($this->taskInterestedIds($task->fresh()), [$new->id]);
        if ($others) {
            Notification::notify($others, $user, 'task_owner', $task,
                $user->name . ' made ' . $new->name . ' the owner of "' . $task->title . '"');
        }

        return response()->json([
            'success'  => true,
            'owner'    => ['id' => $new->id, 'name' => $new->name, 'avatar' => $new->avatar_url],
            'observer' => $addedObserver,
        ]);
    }

    private function taskInterestedIds(Task $task): array
    {
        $task->loadMissing(['members', 'observers']);
        return collect()
            ->push($task->created_by)
            ->push($task->assigned_to)
            ->merge($task->members->pluck('id'))
            ->merge($task->observers->pluck('id'))
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }

    public function move(Request $request, Task $task)
    {
        $user = Auth::user();
        // Only Super Admin, the task's creator, or its assignee may drag-move a card
        // (which changes status/deadline) — plain participants/observers may not.
        if (!$user->isSuperAdmin() && $task->created_by !== $user->id && $task->assigned_to !== $user->id) {
            abort(403);
        }
        $all     = $request->all();
        $updates = ['updated_at' => now()];

        if (array_key_exists('status', $all) && $all['status']) {
            $validStatuses = ['new', 'pending', 'in_progress', 'reviewing', 'paused', 'completed'];
            if (!in_array($all['status'], $validStatuses)) abort(422, 'Invalid status.');
            $updates['status'] = $all['status'];
        }
        if (array_key_exists('deadline', $all)) {
            $newDeadline = $all['deadline'] ?: null;
            // Drag-and-drop sends a date-only string (moving between deadline columns is
            // meant to change the date only). Keep the task's existing time-of-day instead
            // of letting it silently reset to midnight.
            if ($newDeadline && preg_match('/^\d{4}-\d{2}-\d{2}$/', $newDeadline)) {
                $existingTime = $task->deadline ? $task->deadline->format('H:i:s') : '00:00:00';
                $newDeadline  = $newDeadline . ' ' . $existingTime;
            }
            $updates['deadline'] = $newDeadline;
        }

        // Direct DB update — bypass model events that might interfere
        \DB::table('tasks')->where('id', $task->id)->update($updates);

        $task->refresh();
        $mover    = Auth::user();
        $audience = $this->taskInterestedIds($task);

        if (isset($updates['status'])) {
            Notification::notify(
                $audience, $mover, 'task_status', $task,
                $mover->name . ' changed "' . $task->title . '" to ' . $updates['status']
            );
        } elseif (isset($updates['deadline'])) {
            $dlStr = $task->deadline ? $task->deadline->format('M d, Y') : 'no deadline';
            Notification::notify(
                $audience, $mover, 'task_deadline', $task,
                $mover->name . ' moved "' . $task->title . '" — new deadline: ' . $dlStr
            );
        }

        // Let the board tell the user when the (unchanged) time-of-day means the new date is
        // already in the past, e.g. dragging a 6 PM task to "Due today" at 7 PM — otherwise
        // the card would just silently bounce back into Overdue.
        $nowOverdue = $task->status !== 'completed' && $task->deadline && $task->deadline->lt(now());

        return response()->json(['success' => true, 'overdue' => (bool) $nowOverdue]);
    }

    /** Cheap change-marker so open boards can tell when someone else edited a task. */
    public function kanbanVersion()
    {
        return response()->json(['v' => (Task::max('updated_at') ?? '') . '|' . Task::count()]);
    }

    public function kanban(Request $request)
    {
        // The mobile app reads the board too; that must not flip the layout the person chose on the website.
        if (!$request->attributes->get('via_api')) $this->rememberTaskView(Auth::user(), 'kanban');

        // Default to the In Progress filter on a genuine full page load (never on the AJAX
        // re-filter — clearing the chip must actually clear it for the rest of the session, not
        // bounce straight back). A reload hits this same check again with the URL the AJAX call
        // left behind (kbAjaxFilter keeps the address bar in sync via history.replaceState), so
        // clearing the filter and then reloading correctly brings the In Progress default back.
        $hasFilters = $request->hasAny(['status', 'search', 'project_id', 'priority', 'assignee_id']);
        if (!$hasFilters && !$request->ajax()) {
            // keep whatever else was in the link (?task=ID from a notification / push, ?newtask=1&title=…)
            return redirect()->route('tasks.kanban', ['status' => 'in_progress'] + $request->query());
        }

        $user = Auth::user();

        // Task IDs with unseen notifications for this user (AJAX only — not stored in cache)
        $unseenTaskIds = $request->ajax()
            ? Notification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->whereNotNull('task_id')
                ->pluck('task_id')
                ->unique()
                ->values()
                ->toArray()
            : [];

        $buildColumns = function () use ($request, $user, $unseenTaskIds) {
            // Bucket deadlines (overdue/today/this week/…) using the VIEWING user's own timezone,
            // so "today" means their own calendar day, not always Asia/Karachi's.
            $tz          = $user->viewTz();
            $now         = now($tz);
            $todayEnd    = now($tz)->endOfDay();
            $weekEnd     = now($tz)->endOfWeek();
            $nextWeekEnd = now($tz)->addWeek()->endOfWeek();

            $imgExts = ['jpg','jpeg','png','gif','webp','svg'];
            $query = Task::withCount(['files as task_files_count' => fn($q) => $q->where('is_task_attachment', true)])
                ->with(['project', 'assignee', 'creator', 'members:id,name',
                'coverFile' => fn($q) => $q->whereNotNull('disk_path')
                    ->where('is_task_attachment', true)->where('size', '<=', 2 * 1024 * 1024)
                    ->where(function ($q2) use ($imgExts) {
                        $q2->whereIn('mime_type', ['image/jpeg','image/jpg','image/png','image/gif','image/webp','image/svg+xml'])
                           ->orWhere(function ($q3) use ($imgExts) {
                               foreach ($imgExts as $ext) {
                                   $q3->orWhere('name', 'like', "%.$ext");
                               }
                           });
                    })->oldest(),
            ]);

            if (!$user->canViewAllTasks()) {
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                      ->orWhere('assigned_to', $user->id)
                      ->orWhereExists(function ($sub) use ($user) {
                          $sub->from('task_members')
                              ->whereColumn('task_members.task_id', 'tasks.id')
                              ->where('task_members.user_id', $user->id);
                      })
                      ->orWhereExists(function ($sub) use ($user) {
                          $sub->from('task_observers')
                              ->whereColumn('task_observers.task_id', 'tasks.id')
                              ->where('task_observers.user_id', $user->id);
                      });
                });
            }

            if ($request->project_id) {
                $query->where('project_id', $request->project_id);
            }
            $query->search($request->search);
            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }
            if ($request->filled('assignee_id')) {
                $query->where('assigned_to', $request->assignee_id);
            }

            // Capture base query before status filter so clones stay clean
            $baseQuery = clone $query;

            // Sort by last activity (updated_at — bumped by comments/attachments/checklist ticks
            // too, not just field edits), not creation date, so a task someone just acted on
            // rises to the top of its column, like Bitrix.
            if ($request->status) {
                $all = (clone $baseQuery)->whereIn('status', self::expandStatuses([$request->status]))->latest('updated_at')->limit(200)->get();
                $completedTotal = $request->status === 'completed'
                    ? $all->count()
                    : (clone $baseQuery)->where('status', 'completed')->count();
            } else {
                $all = (clone $baseQuery)->where('status', '!=', 'completed')->latest('updated_at')->limit(500)->get();
                $completedTotal = (clone $baseQuery)->where('status', 'completed')->count();
                $all = $all->merge((clone $baseQuery)->where('status', 'completed')->latest('updated_at')->limit(self::KANBAN_COMPLETED_PAGE)->get());
            }

            // Always include tasks with unseen notifications regardless of status/filter
            if (!empty($unseenTaskIds)) {
                $alreadyLoaded = $all->pluck('id')->flip()->toArray();
                $missing = array_diff($unseenTaskIds, array_keys($alreadyLoaded));
                if (!empty($missing)) {
                    $extra = (clone $baseQuery)->whereIn('id', $missing)->get();
                    $all   = $all->merge($extra);
                }
            }

            $columns = [
                'overdue'            => collect(),
                'due_today'          => collect(),
                'due_this_week'      => collect(),
                'due_next_week'      => collect(),
                'no_deadline'        => collect(),
                'due_over_two_weeks' => collect(),
                'completed'          => collect(),
            ];

            foreach ($all as $task) {
                if ($task->status === 'completed') {
                    $columns['completed']->push($task);
                } elseif (is_null($task->deadline)) {
                    $columns['no_deadline']->push($task);
                } else {
                    $dl = $task->deadline->copy()->setTimezone($tz);
                    // Overdue the moment the deadline *time* has passed (same rule as the task
                    // panel, dashboard and Bitrix) — not only once the whole day is over.
                    if ($dl->lt($now)) {
                        $columns['overdue']->push($task);
                    } elseif ($dl->lte($todayEnd)) {
                        $columns['due_today']->push($task);
                    } elseif ($dl->lte($weekEnd)) {
                        $columns['due_this_week']->push($task);
                    } elseif ($dl->lte($nextWeekEnd)) {
                        $columns['due_next_week']->push($task);
                    } else {
                        $columns['due_over_two_weeks']->push($task);
                    }
                }
            }

            return [$columns, $completedTotal];
        };

        // AJAX filter/drag calls always query fresh — no cache so moves reflect immediately
        if ($request->ajax()) {
            [$columns, $completedTotal] = $buildColumns();
        } else {
            $cacheKey = 'kanban_' . Cache::get('kanban_ver', 0) . '_' . $user->id . '_' . md5(json_encode($request->only(
                ['project_id', 'search', 'priority', 'assignee_id', 'status']
            )));
            [$columns, $completedTotal] = Cache::remember($cacheKey, 30, $buildColumns);
        }

        $projects  = Cache::remember('all_projects_list', 120, fn() => Project::orderBy('name')->get(['id', 'name']));
        $employees = Cache::remember('active_employees_list', 120, fn() => User::where('is_active', true)->get(['id', 'name', 'avatar']));

        if ($request->ajax()) {
            $result = [];
            foreach ($columns as $key => $colTasks) {
                $result[$key] = $colTasks->map(fn($t) => [
                    'id'       => $t->id,
                    'title'    => $t->title,
                    'desc'     => $t->description,
                    'priority' => $t->priority,
                    'status'   => $t->status,
                    'deadline' => $t->deadline ? Tz::forViewer($t->deadline, $user)->format('M d, Y, g:i A') : null,
                    'dl_past'  => (bool) ($t->deadline && $t->deadline->lt(now()) && $t->status !== 'completed'),
                    'project'  => $t->project  ? $t->project->name  : null,
                    'assignee'    => $t->assignee ? ['name' => $t->assignee->name, 'avatar' => $t->assignee->avatar_url] : null,
                    'cover_image' => $t->coverFile->first() ? asset($t->coverFile->first()->disk_path) : null,
                    'dl'          => $t->kanbanDeadline($user),
                    'hot'         => in_array($t->priority, ['high', 'urgent'], true),
                    'members'     => $t->members->pluck('name')->values(),
                    'creator'     => $t->creator ? ['name' => $t->creator->name, 'avatar' => $t->creator->avatar_url] : null,
                    'files_count' => (int) $t->task_files_count,
                    // Only Super Admin / creator / assignee may drag this card (matches TaskController::move).
                    'can_move' => $user->isSuperAdmin() || $t->created_by === $user->id || $t->assigned_to === $user->id,
                ])->values();
            }
            return response()->json(['columns' => $result, 'completedTotal' => $completedTotal, 'unseenTaskIds' => $unseenTaskIds]);
        }

        return view('tasks.kanban', compact('columns', 'projects', 'employees', 'completedTotal'));
    }
}
