<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditAdminActions
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ((string) setting('log_audit_active', '1') !== '1'
            || !Auth::check()
            || !$request->is('admin/*')
            || in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $response;
        }

        $user = Auth::user();
        $entry = [
            'time' => now()->toIso8601String(),
            'user_id' => $user->getAuthIdentifier(),
            'user' => $user->email,
            'role' => $user->role,
            'method' => $request->method(),
            'path' => '/'.$request->path(),
            'route' => optional($request->route())->getName(),
            'status' => $response->getStatusCode(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 300),
        ];

        $directory = storage_path('logs');
        if (!is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }
        @file_put_contents(
            $directory.'/audit.log',
            json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        return $response;
    }
}
