<?php

namespace App\Http\Middleware;

use App\Services\CustomerLanguageService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetUserLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $publicLocales = array_keys(config('locales'));
        $supported = array_keys(app(CustomerLanguageService::class)->backend());
        $fallback = app(CustomerLanguageService::class)->backendDefault();
        $routeLocale = strtolower((string) $request->route('locale', ''));
        $userLocale = strtolower((string) ($request->user()?->lang ?: $fallback));

        $locale = in_array($routeLocale, $publicLocales, true)
            ? $routeLocale
            : (in_array($userLocale, $supported, true) ? $userLocale : $fallback);

        app()->setLocale($locale);

        return $next($request);
    }
}
