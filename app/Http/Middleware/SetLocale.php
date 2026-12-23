<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = config('academy.locales');

        // Without an Accept-Language header, keep the configured default (Arabic).
        if ($request->headers->has('Accept-Language')) {
            app()->setLocale($request->getPreferredLanguage($locales) ?? config('app.locale'));
        }

        $response = $next($request);
        $response->headers->set('Content-Language', app()->getLocale());

        return $response;
    }
}
