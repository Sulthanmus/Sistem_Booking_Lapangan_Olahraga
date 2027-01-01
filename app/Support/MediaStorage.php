<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    /**
     * Simpan file upload ke database agar persisten pada hosting serverless.
     */
    public static function put(UploadedFile $file, string $prefix = ''): string
    {
        $bytes = file_get_contents($file->getRealPath());
        if ($bytes === false) {
            throw new \RuntimeException('Gagal membaca file upload.');
        }

        $media = Media::create([
            'public_id' => Str::random(40),
            'nama_file' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'ukuran' => strlen($bytes),
            'data' => base64_encode($bytes),
        ]);

        return 'media/'.$media->public_id;
    }

    /**
     * Hapus media database atau file storage publik lama.
     */
    public static function delete(?string $value): void
    {
        if (! $value) {
            return;
        }

        if (str_starts_with($value, 'media/')) {
            Media::where('public_id', substr($value, 6))->delete();

            return;
        }

        Storage::disk('public')->delete($value);
    }

    /**
     * URL publik untuk media database maupun path storage lama.
     */
    public static function url(?string $value): string
    {
        if (! $value) {
            return '';
        }

        if (str_starts_with($value, 'media/')) {
            return url('/'.$value);
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset('storage/'.$value);
    }
}
