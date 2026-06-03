<?php

namespace App\Filament\Resources\GraficoResource\Widgets;

use App\Models\Manutencao;
use Filament\Widgets\ChartWidget;

class ManutencoesPorMes extends ChartWidget
{
    protected static ?string $heading = 'Manutenções por mês';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Manutenções',
                    'data' => [
                        Manutencao::whereMonth('data_manutencao', 1)->count(),
                        Manutencao::whereMonth('data_manutencao', 2)->count(),
                        Manutencao::whereMonth('data_manutencao', 3)->count(),
                        Manutencao::whereMonth('data_manutencao', 4)->count(),
                        Manutencao::whereMonth('data_manutencao', 5)->count(),
                        Manutencao::whereMonth('data_manutencao', 6)->count(),
                        Manutencao::whereMonth('data_manutencao', 7)->count(),
                        Manutencao::whereMonth('data_manutencao', 8)->count(),
                        Manutencao::whereMonth('data_manutencao', 9)->count(),
                        Manutencao::whereMonth('data_manutencao', 10)->count(),
                        Manutencao::whereMonth('data_manutencao', 11)->count(),
                        Manutencao::whereMonth('data_manutencao', 12)->count(),
                    ],
                ],
            ],
            'labels' => [
                'Jan',
                'Fev',
                'Mar',
                'Abr',
                'Mai',
                'Jun',
                'Jul',
                'Ago',
                'Set',
                'Out',
                'Nov',
                'Dez',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}