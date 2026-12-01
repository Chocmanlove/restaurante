<?php

declare(strict_types=1);

namespace App\Core\Http\Middleware;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RequiereRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()?->rol->value, $roles, true)) {
            throw new ErrorDominio(ErrorGeneral::SinPermiso);
        }

        return $next($request);
    }
}
