<?php

namespace App\Filament\Resources\Fretes\Schemas;

use App\Enums\FreteStatus;
use App\Models\Cliente;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FreteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('codigo_rastreio')
                    ->label('Código de rastreio')
                    ->readOnly()
                    ->default('Código gerado automaticamente')
                    ->required(),
                // Select::make('status')
                //     ->options(FreteStatus::class)
                TextInput::make('status')
                    ->readOnly()
                    ->default('Status padrão: Em trânsito')
                    ->required(),
                TextInput::make('origem')
                    ->required(),
                TextInput::make('destino')
                    ->required(),
                Select::make('remetente_id')
                    ->label('Remetente')
                    ->relationship('remetente', 'nome')
                    ->required(),
                Select::make('destinatario_id')
                    ->label('Destinatário')
                    ->relationship('destinatario', 'nome')
                    ->required()
            ]);
    }
}
