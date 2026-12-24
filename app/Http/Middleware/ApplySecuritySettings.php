<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplySecuritySettings
{
    public function handle(Request $request, Closure $next): Response
    {
        $minutes = max(5, min(10080, (int) setting('security_session_timeout', 120)));
        config(['session.lifetime' => $minutes]);

        return $next($request);
    }
}
