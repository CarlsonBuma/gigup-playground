<?php


use App\Http\Middleware\AccessAdmin;
use App\Http\Middleware\EmailIsVerified;
use App\Http\Middleware\EnsureCommunityOwner;
use App\Http\Middleware\ValidateLinkSignature;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // Middlewares
    ->withMiddleware(function (Middleware $middleware): void {
        
        // Sanctum Middleware
        $middleware->statefulApi();

        // Middleware Aliases
        $middleware->alias([
            'email_is_verified' => EmailIsVerified::class,
            'has_signed_link' => ValidateLinkSignature::class,
            'access_admin' => AccessAdmin::class,
            'community_owner' => EnsureCommunityOwner::class
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
