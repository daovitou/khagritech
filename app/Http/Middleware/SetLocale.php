<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported application locales.
     *
     * @var list<string>
     */
    public const array SUPPORTED = ['km', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $routeLocale = $request->route('locale');
        $queryLocale = $request->query('lang');
        $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;

        $candidate = is_string($routeLocale) && in_array($routeLocale, self::SUPPORTED, true)
            ? $routeLocale
            : (is_string($queryLocale) && in_array($queryLocale, self::SUPPORTED, true)
                ? $queryLocale
                : (is_string($sessionLocale) && in_array($sessionLocale, self::SUPPORTED, true)
                    ? $sessionLocale
                    : 'km'));

        App::setLocale($candidate);
        URL::defaults(['locale' => $candidate]);

        if ($request->hasSession()) {
            $request->session()->put('locale', $candidate);
        }

        return $next($request);
    }
}
