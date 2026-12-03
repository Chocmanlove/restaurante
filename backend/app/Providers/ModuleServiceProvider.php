<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Carta\Contracts\PlatosPedibles;
use App\Modules\Carta\Repositories\CartaRepository;
use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\Repositories\InventarioMesasRepository;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Contracts\ReservaServiceInterface;
use App\Modules\Reservas\Repositories\ReservaRepository;
use App\Modules\Reservas\Services\ReservaService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class ModuleServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        PlatosPedibles::class => CartaRepository::class,
        InventarioMesasInterface::class => InventarioMesasRepository::class,
        ReservaRepositoryInterface::class => ReservaRepository::class,
        ReservaServiceInterface::class => ReservaService::class,
    ];

    public function register(): void
    {
        $this->app->bind(PasswordBroker::class, fn ($app) => $app->make('auth.password.broker'));
    }

    public function boot(): void
    {
        RateLimiter::for('postulaciones', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('api', fn (Request $r) => Limit::perMinute(120)->by($r->user()?->id ?: $r->ip()));
        RateLimiter::for('acceso', fn (Request $r) => Limit::perMinute(5)->by($r->ip().'|'.$r->input('correo')));
    }
}
