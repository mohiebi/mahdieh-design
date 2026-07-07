<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /brief',
            'Disallow: /brief/',
            'Disallow: /de/brief',
            'Disallow: /de/brief/',
            '',
            'Sitemap: https://mahdiehdesign.com/sitemap.xml',
            '',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
