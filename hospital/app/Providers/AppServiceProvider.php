<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Equipamento;
use App\Observers\EquipamentoObserver;
use App\Observers\ManutencaoObserver;
use App\Models\Manutencao;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Equipamento::observe(EquipamentoObserver::class);
        Manutencao::observe(ManutencaoObserver::class);
    }
}