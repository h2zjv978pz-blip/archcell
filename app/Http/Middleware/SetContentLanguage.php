<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetContentLanguage
{
    public function handle(Request $request, Closure $next)
    {
        $lang = $request->query('lang');

        if (in_array($lang, ['en', 'bn'], true)) {
            session(['content_lang' => $lang]);
        }

        return $next($request);
    }
}
