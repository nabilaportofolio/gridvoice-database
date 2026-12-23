<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Throwable;

class ProfilePhotoController extends Controller
{
    /**
     * Store one photo per account in Laravel's non-public storage.
     * No database migration or public storage symlink is required.
     */
    private static function pathFor(User $user): string
    {
        $key = hash_hmac('sha256', (string) $user->getAuthIdentifier(), (string) config('app.key'));

        return storage_path('app/private/gridvoice-profile-photos/' . $key . '.image');
    }

    public static function hasPhoto(User $user): bool
    {
        return (bool) $user->is_active && is_file(self::pathFor($user));
    }

    public function show(Request $request)
    {
        return $this->showFor($request->user());
    }

    /** Foto user lain untuk daftar Users: wajib izin user.read. */
    public function showUser(Request $request, User $user)
    {
        abort_unless($request->user()->hasPermission('user.read'), 403);

        return $this->showFor($user);
    }

    private function showFor(User $user)
    {
        abort_unless($user->is_active && $user->deleted_at === null, 404);

        $path = self::pathFor($user);
        abort_unless(is_file($path), 404);

        $info = @getimagesize($path);
        $mime = $info['mime'] ?? '';
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        $response = response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');

        return $response;
    }

    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);

        $request->validateWithBag('profilePhoto', [
            'photo' => [
                'bail',
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
                'dimensions:min_width=1,min_height=1,max_width=4096,max_height=4096',
            ],
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Gunakan foto JPG, PNG, atau WebP.',
            'photo.mimetypes' => 'Gunakan foto JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.dimensions' => 'Resolusi foto maksimal 4096 × 4096 piksel.',
            'photo.uploaded' => 'Foto gagal di-upload. Coba foto yang lebih kecil.',
        ]);

        $upload = $request->file('photo');
        $source = $upload->getRealPath();
        $info = $source !== false ? @getimagesize($source) : false;
        if (!in_array($info['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return redirect()->route('profile.preview')
                ->withErrors(['photo' => 'File foto tidak valid.'], 'profilePhoto');
        }

        $path = self::pathFor($user);
        $directory = dirname($path);
        $temporary = null;

        try {
            File::ensureDirectoryExists($directory, 0700);

            // Stage the replacement before publishing it. A failed upload
            // should never delete or truncate a previously saved photo.
            $temporary = tempnam($directory, '.photo-');
            if ($temporary === false || dirname($temporary) !== $directory) {
                throw new RuntimeException('Cannot stage profile photo.');
            }
            if (!copy($source, $temporary) || !rename($temporary, $path)) {
                throw new RuntimeException('Cannot save profile photo.');
            }
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('profile.preview')
                ->withErrors(['photo' => 'Foto belum tersimpan. Coba lagi atau hubungi administrator.'], 'profilePhoto');
        } finally {
            if (is_string($temporary) && is_file($temporary)) {
                @unlink($temporary);
            }
        }

        return redirect()->route('profile.preview')
            ->with('profile_photo_success', 'Foto profil berhasil diperbarui.');
    }
}
