<?php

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
        ->assertSee('Sitemap: https://mahdiehdesign.com/sitemap.xml');
});

it('serves the static XML sitemap Google can read', function (): void {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
        ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
        ->assertSee('https://mahdiehdesign.com/projects/arianet')
        ->assertSee('https://mahdiehdesign.com/services/visual-identity')
        ->assertSee('https://mahdiehdesign.com/packages/full-branding-package');
});
