<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    protected $withoutSsr = [
        'admin*',
        'login',
        'register',
        'forgot-password',
        'reset-password/*',
        'brief*',
        'de/brief*',
    ];

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user()?->only([
                    'id',
                    'name',
                    'email',
                    'is_admin',
                ]),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'calendlyUrl' => config('services.calendly_url'),
            'contactEmail' => config('services.contact_email'),
            'seo' => Seo::defaults($request),
        ];
    }
}
