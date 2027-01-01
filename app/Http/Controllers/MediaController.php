<?php

namespace App\Http\Controllers;

use App\Models\Media;

class MediaController extends Controller
{
    public function show(string $publicId)
    {
        $media = Media::where('public_id', $publicId)->firstOrFail();
        $bytes = base64_decode($media->data, true);

        abort_if($bytes === false, 404);

        return response($bytes, 200)
            ->header('Content-Type', $media->mime_type)
            ->header('Content-Length', (string) strlen($bytes))
            ->header('Cache-Control', 'public, max-age=31536000, immutable');
    }
}
