<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectVideoController extends Controller
{
    public function __invoke(string $projectSlug, string $filename): BinaryFileResponse
    {
        $path = public_path("img/project-media/{$projectSlug}/{$filename}");
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => str_ends_with($filename, '.webm') ? 'video/webm' : 'video/mp4',
        ]);
    }
}
