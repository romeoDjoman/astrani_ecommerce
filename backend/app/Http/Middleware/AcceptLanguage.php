<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AcceptLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language', 'fr');
        
        if (in_array(substr($locale, 0, 2), ['fr', 'en'])) {
            app()->setLocale(substr($locale, 0, 2));
        } else {
            app()->setLocale('fr');
        }

        return $next($request);
    }
}
