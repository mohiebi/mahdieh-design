<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

it('serves uploaded video byte ranges for seeking', function () {
    $slug = 'video-test-'.Str::random(12);
    $directory = public_path("img/project-media/{$slug}");
    File::ensureDirectoryExists($directory);
    File::put("{$directory}/clip.mp4", str_repeat('0123456789', 10));

    try {
        $url = route('project-videos.show', ['projectSlug' => $slug, 'filename' => 'clip.mp4']);

        $this->get($url, ['Range' => 'bytes=20-39'])
            ->assertStatus(206)
            ->assertHeader('Accept-Ranges', 'bytes')
            ->assertHeader('Content-Range', 'bytes 20-39/100')
            ->assertHeader('Content-Length', '20')
            ->assertHeader('Content-Type', 'video/mp4');

        $this->get($url, ['Range' => 'bytes=0-9'])
            ->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 0-9/100');

        $this->get(route('project-videos.show', ['projectSlug' => $slug, 'filename' => 'missing.mp4']))
            ->assertNotFound();
    } finally {
        File::delete("{$directory}/clip.mp4");
        rmdir($directory);
    }
});
