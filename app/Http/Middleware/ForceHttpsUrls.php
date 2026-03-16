<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ForceHttpsUrls
{
    public function handle(Request $request, Closure $next)
    {
        // Force HTTPS for all URLs when using ngrok or any HTTPS proxy
        if ($request->header('X-Forwarded-Proto') === 'https' || 
            $request->header('X-Forwarded-Ssl') === 'on' ||
            str_contains($request->header('Host', ''), 'ngrok')) {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
