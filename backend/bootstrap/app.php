<?php

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ExceptionRenderer;
use App\Core\Http\Middleware\CabecerasSeguridad;
use App\Core\Http\Middleware\RegistraAuditoria;
use App\Core\Http\Middleware\RequiereRol;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'v1',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->throttleApi();
        $middleware->appendToGroup('api', RegistraAuditoria::class);
        $middleware->append(CabecerasSeguridad::class);
        $middleware->alias(['rol' => RequiereRol::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(ErrorDominio::class);
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('v1/*') || $request->expectsJson());
        $exceptions->render(
            fn (Throwable $e, Request $request) => $request->is('v1/*') ? ExceptionRenderer::render($e) : null,
        );
    })->create();
