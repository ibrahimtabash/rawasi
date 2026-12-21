<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class HandleInertiaRequests extends Middleware
{
    /**
     * Root template for the marketing single-page application.
     *
     * @var string
     */
    protected $rootView = 'spa';

    /**
     * Translation groups the React pages read from.
     */
    private const TRANSLATION_GROUPS = ['marketing', 'home', 'about', 'products', 'contact', 'support', 'donate'];

    public function share(Request $request): array
    {
        $locale = app()->getLocale();
        $switchLocale = $locale === 'ar' ? 'en' : 'ar';

        return [
            ...parent::share($request),
            'locale' => $locale,
            'dir' => $locale === 'ar' ? 'rtl' : 'ltr',
            'switchLocale' => [
                'code' => $switchLocale,
                'label' => $switchLocale === 'ar' ? 'العربية' : 'English',
                'url' => LaravelLocalization::getLocalizedURL($switchLocale, null, [], true),
            ],
            'routes' => [
                'home' => route('home'),
                'about' => route('about'),
                'products' => route('products'),
                'support' => route('support'),
                'contact' => route('contact'),
                'contactSubmit' => route('contact.submit'),
                'donate' => route('donate'),
                'donateSubmit' => route('donate.submit'),
            ],
            'contactInfo' => config('rawasi'),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
            ],
            't' => fn () => collect(self::TRANSLATION_GROUPS)
                ->mapWithKeys(fn (string $group) => [$group => trans($group)])
                ->all(),
        ];
    }
}
