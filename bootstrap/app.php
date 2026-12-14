<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth.customer' => \App\Http\Middleware\CustomerAuth::class,
            'auth.admin'    => \App\Http\Middleware\AdminAuth::class,
            'kyc.access'    => \App\Http\Middleware\KycAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $e) {})
    ->create();
