<?php

namespace App\Providers;

use App\Models\Peticione;
use App\Policies\PeticionePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Paginación con Bootstrap
        Paginator::useBootstrapFive();

        // Policy de peticiones
        Gate::policy(Peticione::class, PeticionePolicy::class);
    }
}
