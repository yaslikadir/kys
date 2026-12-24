<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prependToGroup('web', [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\ApplySecuritySettings::class,
        ]);
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\HandleMaintenanceMode::class,
            \App\Http\Middleware\AuditAdminActions::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->report(function (Throwable $exception): void {
            try {
                if ((string) setting('notify_system_errors', '0') !== '1') {
                    return;
                }

                $recipient = (string) setting('notify_admin_email', '');
                if (! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                    return;
                }

                $fingerprint = sha1($exception::class.'|'.$exception->getMessage());
                if (! Cache::add('system-error-notification:'.$fingerprint, true, now()->addMinutes(5))) {
                    return;
                }

                $location = app()->runningInConsole() ? 'Komut satırı' : request()->fullUrl();
                Mail::raw(
                    "KysLab kritik sistem hatası\n\n"
                    .'Hata: '.$exception::class."\n"
                    .'Mesaj: '.$exception->getMessage()."\n"
                    .'Konum: '.$location."\n"
                    .'Zaman: '.now()->format('d.m.Y H:i:s'),
                    fn ($message) => $message->to($recipient)->subject('KysLab kritik sistem hatası'),
                );
            } catch (Throwable) {
                // Hata bildirimi ana hatayı gölgelememeli.
            }
        });
    })->create();
