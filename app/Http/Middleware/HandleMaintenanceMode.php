<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class HandleMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldBypass($request) || (string) setting('maintenance_active', '0') !== '1') {
            return $next($request);
        }

        $endTime = setting('maintenance_end_time');
        if ($endTime && Carbon::parse($endTime)->isPast()) {
            return $next($request);
        }

        $allowedIps = collect(explode(',', (string) setting('maintenance_allowed_ips', '')))
            ->map(fn ($ip) => trim($ip))
            ->filter()
            ->all();

        if (in_array($request->ip(), $allowedIps, true)) {
            return $next($request);
        }

        return response()->view('errors.maintenance', [
            'title' => setting('maintenance_title', 'Kısa Bir Süreliğine Bakımdayız'),
            'message' => setting('maintenance_message', 'Altyapı yenileme çalışmalarımız devam ediyor. Kısa süre içinde tekrar burada olacağız.'),
            'endTime' => $endTime ? Carbon::parse($endTime)->format('d.m.Y H:i') : null,
        ], 503);
    }

    private function shouldBypass(Request $request): bool
    {
        return (Auth::check() && Auth::user()?->isAdmin())
            || $request->is('up')
            || $request->is('admin')
            || $request->is('admin/*')
            || $request->is('login')
            || $request->is('login/*')
            || $request->is('logout');
    }
}
