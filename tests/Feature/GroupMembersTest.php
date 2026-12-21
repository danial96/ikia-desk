<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupMembersTest extends TestCase
{
    use RefreshDatabase;

    private function group(User $creator, array $others = []): Conversation
    {
        $c = Conversation::create(['type' => 'group', 'name' => 'Dev Team', 'created_by' => $creator->id]);
        $c->members()->attach(array_merge([$creator->id], array_map(fn ($u) => $u->id, $others)));
        return $c;
    }

    private function emp(string $role = 'employee', bool $active = true): User
    {
        return User::factory()->create(['is_active' => $active, 'role' => $role]);
    }

    public function test_members_list_and_who_can_still_be_added(): void
    {
        $owner = $this->emp(); $in = $this->emp(); $out = $this->emp(); $gone = $this->emp('employee', false);
        $c = $this->group($owner, [$in]);

        $r = $this->actingAs($owner)->getJson("/api/chat/convs/{$c->id}/members")->assertOk()->json();
        $this->assertTrue($r['canManage']);
        $this->assertEqualsCanonicalizing([$owner->id, $in->id], array_column($r['members'], 'id'));
        $this->assertContains($out->id, array_column($r['candidates'], 'id'));
        $this->assertNotContains($gone->id, array_column($r['candidates'], 'id'));   // deactivated people are not offered
        $this->assertNotContains($in->id, array_column($r['candidates'], 'id'));

        // a plain member sees the list but cannot manage, and is offered nobody to add
        $r2 = $this->actingAs($in)->getJson("/api/chat/convs/{$c->id}/members")->assertOk()->json();
        $this->assertFalse($r2['canManage']);
        $this->assertSame([], $r2['candidates']);

        // someone outside the group sees nothing
        $this->actingAs($out)->getJson("/api/chat/convs/{$c->id}/members")->assertForbidden();
    }

    public function test_the_creator_adds_people_and_the_group_is_told(): void
    {
        $owner = $this->emp(); $new = $this->emp();
        $c = $this->group($owner);

        $this->actingAs($owner)->postJson("/api/chat/convs/{$c->id}/members", ['user_ids' => [$new->id]])->assertOk();

        $this->assertTrue($c->fresh()->members->contains('id', $new->id));
        $this->assertTrue(Message::where('conversation_id', $c->id)->where('content', 'like', "%added {$new->name}%")->exists());
        // adding the same person again does nothing
        $this->actingAs($owner)->postJson("/api/chat/convs/{$c->id}/members", ['user_ids' => [$new->id]])->assertStatus(422);
    }

    public function test_an_admin_can_manage_a_group_they_did_not_create_but_a_member_cannot(): void
    {
        $owner = $this->emp(); $member = $this->emp(); $admin = $this->emp('admin'); $new = $this->emp();
        $c = $this->group($owner, [$member, $admin]);

        $this->actingAs($member)->postJson("/api/chat/convs/{$c->id}/members", ['user_ids' => [$new->id]])->assertForbidden();
        $this->actingAs($member)->deleteJson("/api/chat/convs/{$c->id}/members/{$admin->id}")->assertForbidden();
        $this->assertTrue($c->fresh()->members->contains('id', $admin->id));

        $this->actingAs($admin)->postJson("/api/chat/convs/{$c->id}/members", ['user_ids' => [$new->id]])->assertOk();
        $this->actingAs($admin)->deleteJson("/api/chat/convs/{$c->id}/members/{$member->id}")->assertOk();
        $this->assertFalse($c->fresh()->members->contains('id', $member->id));
    }

    public function test_removing_someone_takes_the_chat_away_from_them(): void
    {
        $owner = $this->emp(); $victim = $this->emp();
        $c = $this->group($owner, [$victim]);

        $this->actingAs($owner)->deleteJson("/api/chat/convs/{$c->id}/members/{$victim->id}")->assertOk();

        $this->assertFalse($c->fresh()->members->contains('id', $victim->id));
        $this->actingAs($victim)->getJson("/api/chat/convs/{$c->id}/members")->assertForbidden();
        $this->assertTrue(Message::where('conversation_id', $c->id)->where('content', 'like', "%removed {$victim->name}%")->exists());
    }

    public function test_anyone_can_leave_a_group(): void
    {
        $owner = $this->emp(); $member = $this->emp();
        $c = $this->group($owner, [$member]);

        $this->actingAs($member)->deleteJson("/api/chat/convs/{$c->id}/members/{$member->id}")->assertOk();

        $this->assertFalse($c->fresh()->members->contains('id', $member->id));
        $this->assertTrue(Message::where('conversation_id', $c->id)->where('content', "{$member->name} left the group.")->exists());
    }

    public function test_only_plain_groups_have_editable_members(): void
    {
        $a = $this->emp('admin'); $b = $this->emp();
        $direct = Conversation::create(['type' => 'direct', 'created_by' => $a->id]);
        $direct->members()->attach([$a->id, $b->id]);
        $general = Conversation::create(['type' => 'general', 'name' => 'General', 'created_by' => $a->id]);

        $this->actingAs($a)->getJson("/api/chat/convs/{$direct->id}/members")->assertNotFound();
        $this->actingAs($a)->getJson("/api/chat/convs/{$general->id}/members")->assertNotFound();
        $this->actingAs($a)->postJson("/api/chat/convs/{$direct->id}/members", ['user_ids' => [$b->id]])->assertNotFound();
    }

    public function test_the_pages_have_the_members_ui_and_a_search_in_the_new_group_list(): void
    {
        $u = $this->emp('super_admin');
        $html = $this->actingAs($u)->get('/tasks/kanban?status=in_progress')->assertOk()->getContent();
        $this->assertStringContainsString('/members', $html);
        $this->assertStringContainsString('Leave group', $html);
        $this->assertStringContainsString("grpFilter(this,'chat-group-members')", $html);
        // the list is no longer a small scroll box inside a scroll box
        $this->assertStringNotContainsString('id="chat-group-members" style="display:flex;flex-direction:column;gap:4px;max-height:360px', $html);

        $chat = $this->actingAs($u)->get('/chat')->assertOk()->getContent();
        $this->assertStringContainsString("grpFilter(this,'cp-group-members')", $chat);
        $this->assertStringNotContainsString('max-height:400px;overflow-y:auto;"></div>', $chat);
    }

    public function test_the_creator_and_admins_can_rename_a_group_but_members_cannot(): void
    {
        $owner = $this->emp(); $member = $this->emp(); $admin = $this->emp('admin');
        $c = $this->group($owner, [$member, $admin]);

        $this->actingAs($member)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => 'Hijacked'])->assertForbidden();
        $this->assertSame('Dev Team', $c->fresh()->name);

        $this->actingAs($owner)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => 'Platform Team'])->assertOk()->assertJson(['name' => 'Platform Team']);
        $this->assertSame('Platform Team', $c->fresh()->name);
        $this->assertTrue(Message::where('conversation_id', $c->id)->where('content', 'like', '%renamed the group from "Dev Team" to "Platform Team"%')->exists());

        $this->actingAs($admin)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => '  Ops  '])->assertOk();
        $this->assertSame('Ops', $c->fresh()->name);

        $this->actingAs($owner)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => '   '])->assertStatus(422);
    }

    public function test_deleting_a_group_removes_it_and_its_messages_but_only_for_managers(): void
    {
        $owner = $this->emp(); $member = $this->emp();
        $c = $this->group($owner, [$member]);
        Message::create(['conversation_id' => $c->id, 'user_id' => $owner->id, 'content' => 'hi']);

        $this->actingAs($member)->deleteJson("/api/chat/convs/{$c->id}")->assertForbidden();
        $this->assertNotNull(Conversation::find($c->id));

        $this->actingAs($owner)->deleteJson("/api/chat/convs/{$c->id}")->assertOk();
        $this->assertNull(Conversation::find($c->id));
        $this->assertSame(0, Message::withTrashed()->where('conversation_id', $c->id)->count());
        $this->assertDatabaseMissing('conversation_members', ['conversation_id' => $c->id]);
    }

    public function test_general_direct_and_notes_chats_cannot_be_renamed_or_deleted(): void
    {
        $a = $this->emp('super_admin'); $b = $this->emp();
        $direct = Conversation::create(['type' => 'direct', 'created_by' => $a->id]);
        $direct->members()->attach([$a->id, $b->id]);
        $general = Conversation::create(['type' => 'general', 'name' => 'General', 'created_by' => $a->id]);

        $this->actingAs($a)->patchJson("/api/chat/convs/{$general->id}/name", ['name' => 'X'])->assertNotFound();
        $this->actingAs($a)->deleteJson("/api/chat/convs/{$general->id}")->assertNotFound();
        $this->actingAs($a)->deleteJson("/api/chat/convs/{$direct->id}")->assertNotFound();
        $this->assertNotNull(Conversation::find($direct->id));
    }

    public function test_a_member_made_group_admin_can_manage_that_group_only(): void
    {
        $owner = $this->emp(); $helper = $this->emp(); $plain = $this->emp(); $new = $this->emp();
        $c = $this->group($owner, [$helper, $plain]);
        $other = $this->group($owner, [$helper]);

        // not an admin yet
        $this->actingAs($helper)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => 'X'])->assertForbidden();
        // a plain member cannot hand out admin
        $this->actingAs($plain)->patchJson("/api/chat/convs/{$c->id}/members/{$helper->id}/admin", ['admin' => true])->assertForbidden();

        $this->actingAs($owner)->patchJson("/api/chat/convs/{$c->id}/members/{$helper->id}/admin", ['admin' => true])->assertOk();
        $this->assertTrue(Message::where('conversation_id', $c->id)->where('content', 'like', "%made {$helper->name} an admin%")->exists());

        $list = $this->actingAs($helper)->getJson("/api/chat/convs/{$c->id}/members")->json();
        $this->assertTrue($list['canManage']);
        $row = collect($list['members'])->firstWhere('id', $helper->id);
        $this->assertTrue($row['admin']);
        $this->assertFalse(collect($list['members'])->firstWhere('id', $plain->id)['admin']);

        $this->actingAs($helper)->postJson("/api/chat/convs/{$c->id}/members", ['user_ids' => [$new->id]])->assertOk();
        $this->actingAs($helper)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => 'Renamed'])->assertOk();
        $this->actingAs($helper)->deleteJson("/api/chat/convs/{$c->id}/members/{$plain->id}")->assertOk();

        // admin of one group is nothing in another
        $this->actingAs($helper)->patchJson("/api/chat/convs/{$other->id}/name", ['name' => 'Nope'])->assertForbidden();

        // and it can be taken away again
        $this->actingAs($owner)->patchJson("/api/chat/convs/{$c->id}/members/{$helper->id}/admin", ['admin' => false])->assertOk();
        $this->actingAs($helper)->patchJson("/api/chat/convs/{$c->id}/name", ['name' => 'Again'])->assertForbidden();
    }

    public function test_the_creator_stays_admin_and_cannot_be_removed_by_a_group_admin(): void
    {
        $owner = $this->emp(); $helper = $this->emp();
        $c = $this->group($owner, [$helper]);
        $this->actingAs($owner)->patchJson("/api/chat/convs/{$c->id}/members/{$helper->id}/admin", ['admin' => true])->assertOk();

        $this->actingAs($helper)->patchJson("/api/chat/convs/{$c->id}/members/{$owner->id}/admin", ['admin' => false])->assertStatus(422);
        $this->actingAs($helper)->deleteJson("/api/chat/convs/{$c->id}/members/{$owner->id}")->assertForbidden();
        $this->assertTrue($c->fresh()->members->contains('id', $owner->id));
        // nobody changes their own admin flag
        $this->actingAs($helper)->patchJson("/api/chat/convs/{$c->id}/members/{$helper->id}/admin", ['admin' => false])->assertStatus(422);
    }
}
