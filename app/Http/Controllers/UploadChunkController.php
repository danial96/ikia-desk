<?php

namespace App\Http\Controllers;

use App\Support\Uploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Resumable uploads: the browser sends a file in 1 MB pieces under an id it made up, so an upload that was cut off
 * (page reload, dropped connection) carries on from the pieces the server already has instead of starting over.
 * Pieces wait in storage/app/private/chunks/<user>/<id>; when the last one lands they are joined into the same
 * up_<id>.<ext> file the one-shot /api/upload makes, and the same JSON comes back.
 */
class UploadChunkController extends Controller
{
    private function dir(Request $request, string $id): string
    {
        return storage_path('app/private/chunks/' . $request->user()->id . '/' . $id);
    }

    private function validId(string $id): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9_-]{8,64}$/', $id);
    }

    private function wipe(string $dir): void
    {
        if (!is_dir($dir)) return;
        foreach (glob($dir . '/*') ?: [] as $f) @unlink($f);
        @rmdir($dir);
    }

    /** Half-sent uploads nobody came back for do not stay on disk. */
    private function purgeStale(Request $request): void
    {
        $root = storage_path('app/private/chunks/' . $request->user()->id);
        foreach (glob($root . '/*', GLOB_ONLYDIR) ?: [] as $d) {
            if (filemtime($d) < time() - 2 * 86400) $this->wipe($d);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'id'    => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{8,64}$/'],
                'index' => 'required|integer|min:0|max:500',
                'total' => 'required|integer|min:1|max:500',
                'name'  => 'required|string|max:255',
                'size'  => 'required|integer|min:1|max:' . Uploads::MAX_BYTES,
                'type'  => 'nullable|string|max:150',
                'chunk' => 'required|file|max:2048',
            ]);
            if ($data['index'] >= $data['total']) return response()->json(['error' => 'Bad piece.'], 422);

            $origName = basename(str_replace('\\', '/', $data['name']));
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION)) ?: 'bin';
            if (in_array($ext, Uploads::BLOCKED_EXT, true)) return response()->json(['error' => 'File type not allowed.'], 422);

            $dir = $this->dir($request, $data['id']);
            if (!is_dir($dir)) {
                if ((int) $data['index'] === 0) $this->purgeStale($request);
                mkdir($dir, 0755, true);
            }
            $metaFile = $dir . '/meta.json';
            if (is_file($metaFile)) {
                $meta = json_decode((string) file_get_contents($metaFile), true) ?: [];
                if (($meta['total'] ?? null) !== (int) $data['total'] || ($meta['size'] ?? null) !== (int) $data['size']) {
                    return response()->json(['error' => 'Upload does not match the one that was started.'], 422);
                }
            } else {
                file_put_contents($metaFile, json_encode(['total' => (int) $data['total'], 'size' => (int) $data['size'], 'name' => $origName]));
            }

            $request->file('chunk')->move($dir, (int) $data['index'] . '.part');
            @touch($dir);

            $have = count(glob($dir . '/*.part') ?: []);
            if ($have < (int) $data['total']) {
                return response()->json(['done' => false, 'received' => $have]);
            }

            // every piece is here: join them in order into the stored file
            $uploadPath = Uploads::path();
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $filename = 'up_' . uniqid() . '.' . $ext;
            $dest = $uploadPath . '/' . $filename;
            $out = fopen($dest, 'wb');
            $ok = $out !== false;
            for ($i = 0; $ok && $i < (int) $data['total']; $i++) {
                $part = $dir . '/' . $i . '.part';
                $in = is_file($part) ? fopen($part, 'rb') : false;
                if ($in === false) { $ok = false; break; }
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
            if ($out) fclose($out);
            if (!$ok || filesize($dest) !== (int) $data['size']) {
                @unlink($dest);
                $this->wipe($dir);
                return response()->json(['error' => 'Upload was incomplete. Please try again.'], 422);
            }
            $this->wipe($dir);

            return response()->json([
                'done' => true,
                'url'  => Uploads::urlWithName('uploads/' . $filename, $origName),
                'name' => $origName,
                'mime' => (string) ($data['type'] ?? ''),
                'ext'  => $ext,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'Upload failed. Please try again.'], 500);
        }
    }

    /** Which pieces of this upload the server already holds (so a resumed upload skips them). */
    public function status(Request $request, string $id): JsonResponse
    {
        if (!$this->validId($id)) return response()->json(['received' => []]);
        $have = [];
        foreach (glob($this->dir($request, $id) . '/*.part') ?: [] as $f) $have[] = (int) basename($f, '.part');
        sort($have);
        return response()->json(['received' => $have]);
    }

    /** The user cancelled: throw away what was sent so far. */
    public function destroy(Request $request, string $id): JsonResponse
    {
        if ($this->validId($id)) $this->wipe($this->dir($request, $id));
        return response()->json(['ok' => true]);
    }
}
