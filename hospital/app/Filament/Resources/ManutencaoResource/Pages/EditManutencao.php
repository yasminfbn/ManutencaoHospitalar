<?php

namespace App\Filament\Resources\ManutencaoResource\Pages;

use App\Filament\Resources\ManutencaoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;


class EditManutencao extends EditRecord
{
    protected static string $resource = ManutencaoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function afterCreate(): void
    {
        Notification::make()
        ->success()
        ->title('Deu tudo certo!')
        ->body('Equipamento Editado com Sucesso.')
        ->send();
    
    }
}
