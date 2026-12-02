<?php

namespace App\Http\Middleware;

use App\Services\TurnstileService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTurnstile
{
    public function handle(Request $request, Closure $next): Response
    {
        $turnstile = app(TurnstileService::class);
        $action = $turnstile->actionForRoute($request->route()?->getName());
        if ($action && $request->isMethod('post')
            && ($request->routeIs('password.update') || ! $request->user())
            && ! $request->is('manage', 'manage/*', 'livewire/*')) {
            $turnstile->verify($request->input('cf-turnstile-response'), $request->ip(), $action);
        }

        return $next($request);
    }
}
