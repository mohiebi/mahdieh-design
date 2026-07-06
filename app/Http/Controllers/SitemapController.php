<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Project;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $entries = collect()
            ->merge($this->staticEntries())
            ->merge($this->projectEntries())
            ->merge($this->serviceEntries())
            ->merge($this->packageEntries())
            ->unique(fn (array $entry): string => $entry['locale'].'|'.$entry['path'])
            ->values();

        $xml = view('sitemap', ['entries' => $entries])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function staticEntries(): Collection
    {
        $paths = [
            ['path' => '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['path' => '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/services', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['path' => '/process', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        return collect($paths)->flatMap(fn (array $entry): array => $this->localizedEntries(
            $entry['path'],
            now(),
            $entry['priority'],
            $entry['changefreq']
        ));
    }

    private function projectEntries(): Collection
    {
        return Project::query()
            ->published()
            ->get()
            ->flatMap(fn (Project $project): array => $this->localizedEntries(
                "/projects/{$project->slug}",
                $project->updated_at,
                '0.8',
                'monthly'
            ));
    }

    private function serviceEntries(): Collection
    {
        return Service::query()
            ->active()
            ->get()
            ->flatMap(fn (Service $service): array => $this->localizedEntries(
                "/services/{$service->slug}",
                $service->updated_at,
                '0.8',
                'monthly'
            ));
    }

    private function packageEntries(): Collection
    {
        return Package::query()
            ->active()
            ->get()
            ->flatMap(fn (Package $package): array => $this->localizedEntries(
                "/packages/{$package->slug}",
                $package->updated_at,
                '0.7',
                'monthly'
            ));
    }

    private function localizedEntries(string $path, ?Carbon $lastmod, string $priority, string $changefreq): array
    {
        return array_map(
            fn (string $locale): array => [
                'locale' => $locale,
                'path' => Seo::localizedPath($path, $locale),
                'url' => url(Seo::localizedPath($path, $locale)),
                'alternates' => Seo::alternates($path),
                'lastmod' => ($lastmod ?? now())->toAtomString(),
                'priority' => $priority,
                'changefreq' => $changefreq,
            ],
            Seo::PUBLIC_LOCALES
        );
    }
}
