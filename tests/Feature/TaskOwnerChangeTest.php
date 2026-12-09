<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskOwnerChangeTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'employee', bool $canCreate = true, bool $active = true): User
    {
        return User::factory()->create([
            'role' => $role, 'is_active' => $active,
            'permissions' => $canCreate ? ['create_tasks' => true] : [],
        ]);
    }

    private function task(User $owner, ?User $assignee = null): Task
    {
        return Task::create(['title' => 'T', 'created_by' => $owner->id, 'assigned_to' => $assignee?->id, 'priority' => 'medium', 'status' => 'in_progress']);
    }

    private function give(Task $task, User $as, User $to)
    {
        return $this->actingAs($as)->postJson(route('tasks.owner', $task), ['user_id' => $to->id]);
    }

    public function test_owner_hands_the_task_over_and_stays_as_observer(): void
    {
        $old = $this->person(); $new = $this->person();
        $task = $this->task($old);

        $this->give($task, $old, $new)->assertOk()->assertJson(['success' => true, 'owner' => ['id' => $new->id]]);

        $task->refresh();
        $this->assertSame($new->id, $task->created_by);
        $this->assertTrue($task->observers()->where('user_id', $old->id)->exists());
        $this->assertTrue($task->canBeOpenedBy($old));            // still reachable by the previous owner
    }

    public function test_everything_else_on_the_task_is_untouched(): void
    {
        $old = $this->person(); $new = $this->person(); $assignee = $this->person(); $member = $this->person();
        $task = $this->task($old, $assignee);
        $task->members()->attach($member->id);
        $task->comments()->create(['user_id' => $old->id, 'content' => 'hi']);

        $this->give($task, $old, $new)->assertOk();

        $task->refresh();
        $this->assertSame($assignee->id, $task->assigned_to);
        $this->assertSame('in_progress', $task->status);
        $this->assertSame('medium', $task->priority);
        $this->assertSame([$member->id], $task->members()->pluck('users.id')->all());
        $this->assertSame(1, $task->comments()->count());
    }

    public function test_history_records_the_change(): void
    {
        $old = $this->person(); $new = $this->person();
        $task = $this->task($old);

        $this->give($task, $old, $new)->assertOk();

        $this->assertDatabaseHas('task_activities', [
            'task_id' => $task->id, 'user_id' => $old->id, 'action' => 'changed owner',
            'old_value' => $old->name, 'new_value' => $new->name,
        ]);
        $this->assertDatabaseHas('task_activities', ['task_id' => $task->id, 'action' => 'added observer', 'new_value' => $old->name]);
    }

    public function test_the_new_owner_is_notified_and_leaves_the_observers(): void
    {
        $old = $this->person(); $new = $this->person();
        $task = $this->task($old);
        $task->observers()->attach($new->id);

        $this->give($task, $old, $new)->assertOk();

        $this->assertFalse($task->observers()->where('user_id', $new->id)->exists());
        $this->assertDatabaseHas('notifications', ['user_id' => $new->id, 'type' => 'task_owner', 'task_id' => $task->id]);
        $this->assertSame(0, Notification::where('user_id', $old->id)->count());   // you don't notify yourself
    }

    public function test_a_super_admin_can_hand_over_anyones_task_and_the_old_owner_is_told(): void
    {
        $boss = $this->person('super_admin'); $old = $this->person(); $new = $this->person();
        $task = $this->task($old);

        $this->give($task, $boss, $new)->assertOk();

        $this->assertSame($new->id, $task->fresh()->created_by);
        $this->assertTrue($task->observers()->where('user_id', $old->id)->exists());
        $this->assertDatabaseHas('notifications', ['user_id' => $old->id, 'type' => 'task_owner']);
    }

    public function test_the_outgoing_owner_is_not_made_observer_when_already_responsible_or_participant(): void
    {
        $new = $this->person();

        $a = $this->person(); $taskA = $this->task($a, $a);
        $this->give($taskA, $a, $new)->assertOk();
        $this->assertFalse($taskA->observers()->where('user_id', $a->id)->exists());

        $b = $this->person(); $taskB = $this->task($b);
        $taskB->members()->attach($b->id);
        $this->give($taskB, $b, $new)->assertOk();
        $this->assertFalse($taskB->observers()->where('user_id', $b->id)->exists());
    }

    public function test_only_the_owner_or_a_super_admin_may_do_it(): void
    {
        $owner = $this->person(); $assignee = $this->person(); $admin = $this->person('admin'); $new = $this->person();
        $task = $this->task($owner, $assignee);

        foreach ([$assignee, $admin] as $nope) {
            $this->give($task, $nope, $new)->assertForbidden();
        }
        $this->assertSame($owner->id, $task->fresh()->created_by);
    }

    public function test_the_new_owner_must_be_active_and_allowed_to_create_tasks(): void
    {
        $owner = $this->person(); $task = $this->task($owner);

        $this->give($task, $owner, $this->person('employee', false))->assertStatus(422);
        $this->give($task, $owner, $this->person('employee', true, false))->assertStatus(422);
        $this->give($task, $owner, $owner)->assertStatus(422);
        $this->assertSame($owner->id, $task->fresh()->created_by);

        $this->give($task, $owner, $this->person('admin', false))->assertOk();   // admins always qualify
    }

    public function test_the_task_page_tells_who_may_change_the_owner_and_to_whom(): void
    {
        $owner = $this->person(); $nobody = $this->person('employee', false); $ok = $this->person(); $viewer = $this->person();
        $task = $this->task($owner);
        $task->observers()->attach($viewer->id);

        $json = $this->actingAs($owner)->getJson('/api/local-task/' . $task->id)->assertOk()->json();
        $this->assertTrue($json['canChangeOwner']);
        $this->assertContains($ok->id, $json['ownerCandidates']);
        $this->assertNotContains($nobody->id, $json['ownerCandidates']);
        $this->assertNotContains($owner->id, $json['ownerCandidates']);

        $json = $this->actingAs($viewer)->getJson('/api/local-task/' . $task->id)->assertOk()->json();
        $this->assertFalse($json['canChangeOwner']);
        $this->assertSame([], $json['ownerCandidates']);
    }

    public function test_new_owner_gets_the_owners_powers(): void
    {
        $old = $this->person(); $new = $this->person();
        $task = $this->task($old);
        $this->give($task, $old, $new)->assertOk();

        $this->actingAs($new)->patchJson(route('tasks.field', $task), ['field' => 'priority', 'value' => 'urgent'])->assertOk();
        $this->actingAs($old)->patchJson(route('tasks.field', $task), ['field' => 'priority', 'value' => 'low'])->assertForbidden();
    }
}
