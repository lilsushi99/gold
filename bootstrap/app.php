<?php

use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->alias([
            'permission' => EnsurePermission::class,
            'super' => EnsureSuperAdmin::class,
            'password.changed' => EnsurePasswordChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Visitors get the editable, branded 404 page (admin and JSON requests keep the default).
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('admin', 'admin/*', 'storage/*', 'assets/*')) {
                return null;
            }
            try {
                return app(\App\Http\Controllers\PageController::class)->notFound();
            } catch (\Throwable) {
                return null;
            }
        });
    })->create();

// cPanel layout B: the app sits outside the web root (e.g. /home/USER/orisa) and the web root is the sibling
// /home/USER/public_html. Detect it so web requests AND artisan (config:cache) agree where uploads/assets live.
if (! is_dir($app->basePath('public')) && is_dir($webRoot = dirname($app->basePath()).'/public_html')) {
    $app->usePublicPath($webRoot);
}

return $app;
