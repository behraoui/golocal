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
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (!in_array($locale, ['en', 'fr', 'ar'])) {
            // If the locale is not supported, default to English
            // and redirect to the URL with the default locale.
            return redirect('/en' . $request->getPathInfo());
        }

        App::setLocale($locale);

        // Set the default locale for URL generation
        URL::defaults(['locale' => $locale]);

        return $next($request);
    }
}
