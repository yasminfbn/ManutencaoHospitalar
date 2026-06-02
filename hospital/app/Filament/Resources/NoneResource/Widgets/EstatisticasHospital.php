<?php

namespace App\Filament\Widgets;

use App\Models\Equipamento;
use App\Models\Manutencao;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EstatisticasHospital extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Equipamentos', Equipamento::count())
                ->description('Equipamentos cadastrados')
                ->descriptionIcon('heroicon-m-heart')
                ->color('primary'),

            Stat::make('Manutenções', Manutencao::count())
                ->description('Total de manutenções')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('info'),

            Stat::make(
                'Operacionais',
                Manutencao::where('status_operacional', 'Operacional')->count()
            )
                ->description('Prontos para uso')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(
                'Em Manutenção',
                Manutencao::where('status_operacional', 'Em Manutenção')->count()
            )
                ->description('Equipamentos indisponíveis')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
                
            Stat::make(
                'Próximas Preventivas',
                 Manutencao::whereDate('data_preventiva', '<=', now()->addDays(30))->count()
            )
                ->description('Próximos 30 dias')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning')    
        ];
    }
}