<?php

namespace App\Providers;

use App\Repositories\CursoRepository;
use App\Repositories\DireccionRepository;
use App\Repositories\EstudianteRepository;
use App\Repositories\InscripcionRepository;
use App\Repositories\ProfesorRepository;
use App\Repositories\Contracts\CursoRepositoryInterface;
use App\Repositories\Contracts\DireccionRepositoryInterface;
use App\Repositories\Contracts\EstudianteRepositoryInterface;
use App\Repositories\Contracts\InscripcionRepositoryInterface;
use App\Repositories\Contracts\ProfesorRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EstudianteRepositoryInterface::class, EstudianteRepository::class);
        $this->app->bind(ProfesorRepositoryInterface::class, ProfesorRepository::class);
        $this->app->bind(DireccionRepositoryInterface::class, DireccionRepository::class);
        $this->app->bind(CursoRepositoryInterface::class, CursoRepository::class);
        $this->app->bind(InscripcionRepositoryInterface::class, InscripcionRepository::class);
    }

    public function boot(): void {}
}
