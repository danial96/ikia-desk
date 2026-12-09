<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Uploads;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ChunkUploadTest extends TestCase
{
    use RefreshDatabase;

    private array $made = [];

    protected function tearDown(): void
    {
        foreach ($this->made as $f) @unlink(Uploads::path($f));
        foreach (glob(storage_path('app/private/chunks/*/chunktest*')) ?: [] as $d) {
            foreach (glob($d . '/*') ?: [] as $f) @unlink($f);
            @rmdir($d);
        }
        parent::tearDown();
    }

    private function piece(User $u, string $id, int $i, int $total, string $body, int $size, string $name = 'clip.mp4')
    {
        return $this->actingAs($u)->postJson('/api/upload/chunk', [
            'id' => $id, 'index' => $i, 'total' => $total, 'name' => $name, 'size' => $size, 'type' => 'video/mp4',
            'chunk' => UploadedFile::fake()->createWithContent('part', $body),
        ]);
    }

    public function test_pieces_are_joined_in_order_into_one_stored_file(): void
    {
        $u = User::factory()->create(['is_active' => true]);
        $id = 'chunktest-join-1';

        // out of order on purpose: 1, 0, then the last one
        $this->piece($u, $id, 1, 3, 'BBB', 9)->assertOk()->assertJson(['done' => false, 'received' => 1]);
        $this->piece($u, $id, 0, 3, 'AAA', 9)->assertOk()->assertJson(['done' => false, 'received' => 2]);
        $r = $this->piece($u, $id, 2, 3, 'CCC', 9)->assertOk()->assertJson(['done' => true, 'name' => 'clip.mp4', 'ext' => 'mp4'])->json();

        $stored = explode('/', explode('/uploads/', $r['url'])[1])[0];
        $this->made[] = $stored;
        $this->assertSame('AAABBBCCC', file_get_contents(Uploads::path($stored)));
        $this->assertDirectoryDoesNotExist(storage_path('app/private/chunks/' . $u->id . '/' . $id));
    }

    public function test_a_resumed_upload_can_ask_which_pieces_the_server_already_has(): void
    {
        $u = User::factory()->create(['is_active' => true]);
        $id = 'chunktest-status-1';

        $this->actingAs($u)->getJson('/api/upload/chunk/' . $id)->assertOk()->assertJson(['received' => []]);
        $this->piece($u, $id, 0, 3, 'AAA', 9);
        $this->piece($u, $id, 2, 3, 'CCC', 9);
        $this->actingAs($u)->getJson('/api/upload/chunk/' . $id)->assertOk()->assertJson(['received' => [0, 2]]);

        // another person's pieces are not visible to someone else
        $other = User::factory()->create(['is_active' => true]);
        $this->actingAs($other)->getJson('/api/upload/chunk/' . $id)->assertOk()->assertJson(['received' => []]);
    }

    public function test_cancelling_throws_away_what_was_sent(): void
    {
        $u = User::factory()->create(['is_active' => true]);
        $id = 'chunktest-cancel-1';
        $this->piece($u, $id, 0, 3, 'AAA', 9)->assertOk();
        $this->assertDirectoryExists(storage_path('app/private/chunks/' . $u->id . '/' . $id));

        $this->actingAs($u)->deleteJson('/api/upload/chunk/' . $id)->assertOk();
        $this->assertDirectoryDoesNotExist(storage_path('app/private/chunks/' . $u->id . '/' . $id));
    }

    public function test_dangerous_types_and_oversize_files_are_refused(): void
    {
        $u = User::factory()->create(['is_active' => true]);

        $this->piece($u, 'chunktest-bad-1', 0, 1, 'x', 1, 'run.php')->assertStatus(422)->assertJson(['error' => 'File type not allowed.']);
        $this->piece($u, 'chunktest-big-1', 0, 1, 'x', Uploads::MAX_BYTES + 1)->assertStatus(422);
    }

    public function test_a_file_whose_pieces_do_not_add_up_to_the_declared_size_is_rejected(): void
    {
        $u = User::factory()->create(['is_active' => true]);
        $id = 'chunktest-short-1';

        $this->piece($u, $id, 0, 2, 'AAA', 100)->assertOk();
        $this->piece($u, $id, 1, 2, 'BBB', 100)->assertStatus(422);
        $this->assertDirectoryDoesNotExist(storage_path('app/private/chunks/' . $u->id . '/' . $id));
    }

    public function test_guests_cannot_upload_pieces(): void
    {
        $this->postJson('/api/upload/chunk', [])->assertUnauthorized();
    }

    public function test_the_page_wires_up_resumable_uploads(): void
    {
        $u = User::factory()->create(['is_active' => true, 'role' => 'super_admin']);
        $html = $this->actingAs($u)->get('/tasks/kanban?status=in_progress')->assertOk()->getContent();

        // pieces go to the chunk route, the file is kept in IndexedDB, and a reload picks the upload up again
        $this->assertStringContainsString("'/api/upload/chunk'", $html);
        $this->assertStringContainsString("indexedDB.open('ikia-uploads', 1)", $html);
        $this->assertStringContainsString('async function resumeUploads()', $html);
        $this->assertStringContainsString('window.tpCurrentTaskId', $html);
    }
}
