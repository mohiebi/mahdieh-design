<?php

use App\Models\Project;

it('renders canonical and hreflang tags for public pages', function (): void {
    $projectsUrl = url('/projects');

    $this->get('/projects?scope=recent')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.$projectsUrl.'">', false)
        ->assertSee('hreflang="en"', false)
        ->assertSee('hreflang="de"', false)
        ->assertSee('hreflang="x-default"', false)
        ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large">', false);
});

it('marks auth and workflow pages as noindex', function (): void {
    $this->get('/register')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
});

it('serves robots txt with the sitemap location', function (): void {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.url('/sitemap.xml'));
});

it('serves a public sitemap with localized project URLs only for published projects', function (): void {
    Project::create([
        'slug' => 'published-project',
        'title' => 'Published Project',
        'client' => 'Client',
        'year' => '2026',
        'category' => 'Branding',
        'description' => 'Visible project.',
        'sort_order' => 0,
        'is_published' => true,
    ]);

    Project::create([
        'slug' => 'draft-project',
        'title' => 'Draft Project',
        'client' => 'Client',
        'year' => '2026',
        'category' => 'Branding',
        'description' => 'Hidden project.',
        'sort_order' => 1,
        'is_published' => false,
    ]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(url('/projects/published-project'))
        ->assertSee(url('/de/projects/published-project'))
        ->assertDontSee('draft-project');
});
