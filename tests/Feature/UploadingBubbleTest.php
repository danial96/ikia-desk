<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UploadingBubbleTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_photo_being_sent_is_taken_out_of_the_uploading_bubble_so_it_does_not_show_twice(): void
    {
        $u    = User::factory()->create(['is_active' => true, 'role' => 'super_admin']);
        $html = $this->actingAs($u)->get('/tasks/kanban?status=in_progress')->assertOk()->getContent();

        // a chat draws its own bubble when the send starts, so the file leaves the uploading bubble then; a task comment has none, so it stays until the server has it
        $this->assertStringContainsString("(it.st === 'sending' && !tgt.echo)", $html);
        $this->assertStringContainsString("it.st = 'sending'; paint();", $html);
        $this->assertStringContainsString("if (!list.length) { pending.style.display = 'none'; return; }", $html);
    }

    public function test_every_kind_of_file_shows_progress_while_uploading_and_sending(): void
    {
        $u    = User::factory()->create(['is_active' => true, 'role' => 'super_admin']);
        $html = $this->actingAs($u)->get('/tasks/kanban?status=in_progress')->assertOk()->getContent();

        // videos and documents get a tile too (not only photos), with a % that fills and "Sending…" afterwards
        $this->assertStringContainsString("'fa-video' : 'fa-file'", $html);
        $this->assertStringContainsString('Uploading… ', $html);
        $this->assertStringContainsString('Sending…', $html);
        // real upload progress (fetch cannot report it) and a way to stop one
        $this->assertStringContainsString('x.upload.onprogress', $html);
        $this->assertStringContainsString('data-cancel', $html);
        // sending is held back while a file is still going up
        $this->assertStringContainsString("uploadGuard('chat-textarea')", $html);
        $this->assertStringContainsString("uploadGuard('tp-comment-text')", $html);
    }
}
