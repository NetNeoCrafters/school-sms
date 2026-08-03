<?php
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
/*
|--------------------------------------------------------------------------
| Replace the ENTIRE contents of bootstrap/app.php with this file.
| This registers the "role" middleware alias and tells Laravel where
| to send guests who try to access a protected page.
|--------------------------------------------------------------------------
*/
return Application::configure(basePath: dirname(__DIR__))
->withRouting(
    web: __DIR__.'/../routes/web.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
                'role' => EnsureUserHasRole::class,
        ]);
        $middleware->redirectGuestsTo('/login');
})
->withExceptions(function (Exceptions $exceptions) {
        //
})->create();
