<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ManutencaoResource\Pages;
use App\Models\Manutencao;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManutencaoResource extends Resource
{
    protected static ?string $model = Manutencao::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    
    protected static ?string $navigationLabel = 'Manutenções';

    protected static ?string $modelLabel = 'Manutenção';

    protected static ?string $pluralModelLabel = 'Manutenções';

    protected static ?string $navigationGroup = 'Gestão Hospitalar';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('codigo')
                    ->label('Código do Equipamento')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('tipo')
                    ->label('Tipo do Equipamento')
                    ->options([
                        'Monitor Cardíaco' => 'Monitor Cardíaco',
                        'Ventilador Pulmonar' => 'Ventilador Pulmonar',
                        'Bomba de Infusão' => 'Bomba de Infusão',
                        'Desfibrilador' => 'Desfibrilador',
                        'Tomógrafo' => 'Tomógrafo',
                        'Ultrassom' => 'Ultrassom',
                    ])
                    ->searchable()
                    ->required(),

                Forms\Components\DatePicker::make('data_manutencao')
                    ->label('Data da Manutenção')
                    ->required(),

                Forms\Components\DatePicker::make('data_preventiva')
                    ->label('Próxima Manutenção Preventiva')
                    ->required(),

                Forms\Components\TextInput::make('localizacao')
                    ->label('Localização')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('status_operacional')
                    ->label('Status Operacional')
                    ->options([
                        'Operacional' => 'Operacional',
                        'Em Manutenção' => 'Em Manutenção',
                        'Inativo' => 'Inativo',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('codigo')
                    ->label('Código do Equipamento')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tipo')
                    ->label('Tipo do Equipamento')
                    ->searchable(),

                Tables\Columns\TextColumn::make('data_manutencao')
                    ->label('Data da Manutenção')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('data_preventiva')
                    ->label('Próxima Manutenção')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('localizacao')
                    ->label('Localização')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status_operacional')
                    ->label('Status Operacional')
                    ->badge(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManutencaos::route('/'),
            'create' => Pages\CreateManutencao::route('/create'),
            'edit' => Pages\EditManutencao::route('/{record}/edit'),
        ];
    }
}