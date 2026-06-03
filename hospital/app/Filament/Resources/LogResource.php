<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogResource\Pages;
use App\Models\Log;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LogResource extends Resource
{
    protected static ?string $model = Log::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Logs';

    protected static ?string $modelLabel = 'Log';

    protected static ?string $pluralModelLabel = 'Logs';

    /* ---------------------------
     | FORM (não usado em logs)
     ----------------------------*/
    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    /* ---------------------------
     | TABLE (LISTA DE LOGS)
     ----------------------------*/
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('acao')
                    ->label('Ação')
                    ->badge(),

                Tables\Columns\TextColumn::make('modelo')
                    ->label('Modelo'),

                Tables\Columns\TextColumn::make('id_modelo')
                    ->label('ID'),

                Tables\Columns\TextColumn::make('descricao')
                    ->label('Descrição')
                    ->limit(40),

                Tables\Columns\TextColumn::make('usuario.name')
                    ->label('Usuário'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime(),
            ])
            ->actions([]) // sem editar / deletar / view
            ->bulkActions([]);
    }

    /* ---------------------------
     | RELAÇÕES
     ----------------------------*/
    public static function getRelations(): array
    {
        return [];
    }

    /* ---------------------------
     | PÁGINAS (SEM VIEW PARA EVITAR ERRO)
     ----------------------------*/
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLogs::route('/'),
        ];
    }

    /* ---------------------------
     | BLOQUEAR CRUD (SEGURANÇA)
     ----------------------------*/
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}