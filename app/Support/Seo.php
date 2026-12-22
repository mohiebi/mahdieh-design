<?php

namespace App\Support;

use App\Models\Package;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Seo
{
    public const DEFAULT_LOCALE = 'en';

    public const PUBLIC_LOCALES = ['en', 'de'];

    private const SITE_NAME = 'Mahdieh Baghoolizadeh';

    private const DEFAULT_DESCRIPTION = 'Brand identity, visual systems, and packaging design for ambitious brands across Canada, the UK, and the Middle East.';

    public static function defaults(Request $request): array
    {
        $basePath = self::basePathForRequest($request);
        $locale = self::publicLocaleForRequest($request);

        return self::make(
            title: 'Mahdieh Baghoolizadeh - Brand Identity Designer',
            description: self::DEFAULT_DESCRIPTION,
            path: $basePath,
            locale: $locale,
            robots: self::shouldNoindex($request) ? 'noindex, nofollow' : null,
            structuredData: self::siteStructuredData()
        );
    }

    public static function page(string $title, string $description, ?string $path = null, ?string $locale = null, array $structuredData = []): array
    {
        return self::make(
            title: self::title($title),
            description: $description,
            path: $path ?? self::basePathForRequest(request()),
            locale: $locale ?? self::publicLocaleForRequest(request()),
            structuredData: $structuredData
        );
    }

    public static function project(Project $project, string $locale, string $title, string $description, ?string $image = null): array
    {
        $path = "/projects/{$project->slug}";

        return self::make(
            title: self::title($title),
            description: $description,
            image: $image,
            path: $path,
            locale: $locale,
            type: 'article',
            structuredData: [
                self::breadcrumbs([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Projects', 'path' => '/projects'],
                    ['name' => $title, 'path' => $path],
                ], $locale),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CreativeWork',
                    '@id' => url(self::localizedPath($path, $locale)).'#creative-work',
                    'name' => $title,
                    'description' => $description,
                    'url' => url(self::localizedPath($path, $locale)),
                    'image' => $image ? self::absoluteUrl($image) : self::defaultImage(),
                    'creator' => [
                        '@type' => 'Person',
                        'name' => self::SITE_NAME,
                    ],
                    'dateCreated' => $project->year,
                    'about' => $project->category,
                    'client' => [
                        '@type' => 'Organization',
                        'name' => $project->client,
                    ],
                ],
            ]
        );
    }

    public static function service(Service $service, string $locale, string $title, string $description): array
    {
        $path = "/services/{$service->slug}";

        return self::make(
            title: self::title($title),
            description: $description,
            path: $path,
            locale: $locale,
            structuredData: [
                self::breadcrumbs([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Services', 'path' => '/services'],
                    ['name' => $title, 'path' => $path],
                ], $locale),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    '@id' => url(self::localizedPath($path, $locale)).'#service',
                    'name' => $title,
                    'description' => $description,
                    'url' => url(self::localizedPath($path, $locale)),
                    'provider' => [
                        '@type' => 'Person',
                        'name' => self::SITE_NAME,
                    ],
                ],
            ]
        );
    }

    public static function package(Package $package, string $locale, string $title, string $description): array
    {
        $path = "/packages/{$package->slug}";

        return self::make(
            title: self::title($title),
            description: $description,
            path: $path,
            locale: $locale,
            structuredData: [
                self::breadcrumbs([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Services', 'path' => '/services'],
                    ['name' => $title, 'path' => $path],
                ], $locale),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Offer',
                    '@id' => url(self::localizedPath($path, $locale)).'#offer',
                    'name' => $title,
                    'description' => $description,
                    'url' => url(self::localizedPath($path, $locale)),
                    'seller' => [
                        '@type' => 'Person',
                        'name' => self::SITE_NAME,
                    ],
                    'priceCurrency' => self::currencyForLocale($locale),
                    'price' => self::priceForLocale($package, $locale),
                    'availability' => 'https://schema.org/InStock',
                ],
            ]
        );
    }

    public static function localizedPath(string $path, string $locale): string
    {
        $cleanPath = self::stripLocale($path);

        if ($locale === 'de') {
            return $cleanPath === '/' ? '/de' : "/de{$cleanPath}";
        }

        return $cleanPath;
    }

    public static function stripLocale(string $path): string
    {
        $path = '/'.ltrim(Str::before(Str::before($path, '?'), '#'), '/');

        if (preg_match('#^/brief/(fa|de)(/thanks)?$#', $path, $matches)) {
            return '/brief'.($matches[2] ?? '');
        }

        if (preg_match('#^/(process|services|packages/[^/]+)(?:/fa)$#', $path, $matches)) {
            return "/{$matches[1]}";
        }

        if (preg_match('#^/services/([^/]+)/fa$#', $path, $matches)) {
            return "/services/{$matches[1]}";
        }

        $stripped = preg_replace('#^/(fa|de)(?=/|$)#', '', $path);

        return $stripped === '' ? '/' : $stripped;
    }

    public static function alternates(string $path): array
    {
        return [
            ['hreflang' => 'en', 'url' => url(self::localizedPath($path, 'en'))],
            ['hreflang' => 'de', 'url' => url(self::localizedPath($path, 'de'))],
            ['hreflang' => 'x-default', 'url' => url(self::localizedPath($path, self::DEFAULT_LOCALE))],
        ];
    }

    public static function absoluteUrl(?string $url): string
    {
        if (! $url) {
            return self::defaultImage();
        }

        if (Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        return url('/'.ltrim($url, '/'));
    }

    public static function isPublicLocale(string $locale): bool
    {
        return in_array($locale, self::PUBLIC_LOCALES, true);
    }

    public static function publicLocaleForRequest(Request $request): string
    {
        return Str::startsWith('/'.$request->path(), '/de') ? 'de' : self::DEFAULT_LOCALE;
    }

    public static function basePathForRequest(Request $request): string
    {
        return self::stripLocale('/'.$request->path());
    }

    private static function make(
        string $title,
        string $description,
        ?string $image = null,
        ?string $path = null,
        ?string $locale = null,
        ?string $robots = null,
        string $type = 'website',
        array $structuredData = []
    ): array {
        $path ??= self::basePathForRequest(request());
        $requestedLocale = $locale ?? self::DEFAULT_LOCALE;
        $locale = self::isPublicLocale($requestedLocale) ? $requestedLocale : self::DEFAULT_LOCALE;
        $canonical = url(self::localizedPath($path, $locale));
        $image = self::absoluteUrl($image);
        $robots ??= self::isPublicLocale($requestedLocale) ? 'index, follow, max-image-preview:large' : 'noindex, nofollow';

        return [
            'locale' => $locale,
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'alternates' => self::alternates($path),
            'robots' => $robots,
            'type' => $type,
            'siteName' => self::SITE_NAME,
            'image' => $image,
            'url' => $canonical,
            'structuredData' => array_values(array_filter([
                self::siteStructuredData(),
                ...$structuredData,
            ])),
        ];
    }

    private static function shouldNoindex(Request $request): bool
    {
        $routeName = (string) $request->route()?->getName();
        $path = '/'.$request->path();

        return $request->is('admin*')
            || $request->is('login', 'register', 'forgot-password', 'reset-password/*', 'brief*', 'de/brief*')
            || Str::startsWith($routeName, 'admin.')
            || in_array($routeName, ['login', 'register'], true)
            || Str::startsWith($routeName, 'brief.')
            || Str::contains($path, ['/fa', '/brief/fa']);
    }

    private static function title(string $title): string
    {
        return Str::contains($title, self::SITE_NAME) ? $title : "{$title} - ".self::SITE_NAME;
    }

    private static function breadcrumbs(array $items, string $locale): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item['name'],
                    'item' => url(self::localizedPath($item['path'], $locale)),
                ],
                $items,
                array_keys($items)
            ),
        ];
    }

    private static function siteStructuredData(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => url('/').'#website',
                    'name' => self::SITE_NAME,
                    'url' => url('/'),
                    'inLanguage' => self::PUBLIC_LOCALES,
                ],
                [
                    '@type' => 'Person',
                    '@id' => url('/').'#person',
                    'name' => self::SITE_NAME,
                    'url' => url('/'),
                    'jobTitle' => 'Brand Identity Designer',
                    'knowsAbout' => [
                        'Brand Strategy',
                        'Visual Identity',
                        'Packaging Design',
                        'Art Direction',
                    ],
                ],
                [
                    '@type' => 'ProfessionalService',
                    '@id' => url('/').'#professional-service',
                    'name' => self::SITE_NAME,
                    'url' => url('/'),
                    'description' => self::DEFAULT_DESCRIPTION,
                    'image' => self::defaultImage(),
                    'areaServed' => ['Canada', 'United Kingdom', 'Middle East', 'Germany'],
                    'provider' => [
                        '@id' => url('/').'#person',
                    ],
                ],
            ],
        ];
    }

    private static function defaultImage(): string
    {
        return url('/og-image.png');
    }

    private static function currencyForLocale(string $locale): string
    {
        return $locale === 'de' ? 'EUR' : 'USD';
    }

    private static function priceForLocale(Package $package, string $locale): ?string
    {
        $price = $locale === 'de' ? $package->price_eur : $package->price_usd;

        return $price === null ? null : (string) $price;
    }
}
