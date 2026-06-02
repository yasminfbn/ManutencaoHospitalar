<?php

namespace App\Filament\Resources\ManutencaoResource\Pages;

use App\Filament\Resources\ManutencaoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Equipamento;
use Filament\Notifications\Notification;

class CreateManutencao extends CreateRecord
{
    protected static string $resource = ManutencaoResource::class;

    protected function beforeCreate(): void
    {
        $data = $this -> data;
        $codigo = $this->data['codigo'];
        $equipamento = Equipamento::where('codigo', $codigo)->first();

        if(!$equipamento){
            Notification::make()
            ->danger()
            ->title('Código Inválido!')
            ->body('Código não reconhecido.')
            ->send();
        
            $this->halt();
        }

    }

    protected function afterCreate(): void
    {
        Notification::make()
        ->success()
        ->title('Deu tudo certo!')
        ->body('Manutenção Registrada.')
        ->send();
    
    }
}
