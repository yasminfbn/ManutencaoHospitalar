<?php

namespace App\Filament\Resources\EquipamentoResource\Pages;

use App\Filament\Resources\EquipamentoResource;
use Filament\Actions;
use App\Models\Equipamento;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateEquipamento extends CreateRecord
{
    protected static string $resource = EquipamentoResource::class;
    protected function beforeCreate(): void
    {
        $data = $this -> data;
        $codigo = $this->data['codigo'];
        $duplicado = Equipamento::where('codigo', $codigo)->first();

        if($duplicado){
            Notification::make()
            ->danger()
            ->title('Código Duplicado!')
            ->body('Já existe um equipamento com essa código.')
            ->send();
        
            $this->halt();
        }

    }

    protected function afterCreate(): void
    {
        Notification::make()
        ->success()
        ->title('Deu tudo certo!')
        ->body('Equipamento Registrado.')
        ->send();
    
    }
}
