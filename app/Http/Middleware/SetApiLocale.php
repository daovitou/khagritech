<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $queryLocale = $request->query('lang');
        $locale = 'en';

        if (is_string($queryLocale) && in_array($queryLocale, SetLocale::SUPPORTED, true)) {
            $locale = $queryLocale;
        } else {
            $preferred = $request->getPreferredLanguage(['km', 'en']);
            if (is_string($preferred) && in_array($preferred, SetLocale::SUPPORTED, true)) {
                $locale = $preferred;
            }
        }

        App::setLocale($locale);

        return $next($request);
    }
}
