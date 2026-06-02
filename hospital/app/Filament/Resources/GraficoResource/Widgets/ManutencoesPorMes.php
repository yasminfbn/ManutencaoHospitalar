<?php

namespace App\Filament\Resources\GraficoResource\Widgets;

use App\Models\Manutencao;
use Filament\Widgets\ChartWidget;

class ManutencoesPorMes extends ChartWidget
{
    // Título que aparece acima do gráfico
    protected static ?string $heading = 'Manutenções por mês';

    // Faz o gráfico ocupar mais espaço (centraliza melhor no dashboard)
    protected int | string | array $columnSpan = 'full';

    /**
     * Aqui montamos os dados do gráfico
     * Ele usa consultas no banco para contar manutenções por mês
     */
    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    // Nome da legenda do gráfico
                    'label' => 'Manutenções',

                    // Quantidade de manutenções por mês (jan a jun)
                    'data' => [
                        Manutencao::whereMonth('data_manutencao', 1)->count(), // Janeiro
                        Manutencao::whereMonth('data_manutencao', 2)->count(), // Fevereiro
                        Manutencao::whereMonth('data_manutencao', 3)->count(), // Março
                        Manutencao::whereMonth('data_manutencao', 4)->count(), // Abril
                        Manutencao::whereMonth('data_manutencao', 5)->count(), // Maio
                        Manutencao::whereMonth('data_manutencao', 6)->count(), // Junho
                    ],
                ],
            ],

            // Rótulos do eixo X (meses)
            'labels' => [
                'Jan',
                'Fev',
                'Mar',
                'Abr',
                'Mai',
                'Jun',
            ],
        ];
    }

    /**
     * Tipo do gráfico
     * opções: bar, line, pie, doughnut, radar etc.
     */
    protected function getType(): string
    {
        return 'bar';
    }
}