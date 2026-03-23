<?php

namespace App\Filament\Resources\Nodes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('hostname'),
                TextInput::make('ip_address')
                    ->required(),
                TextInput::make('ssh_port')
                    ->required()
                    ->numeric()
                    ->default(22),
                TextInput::make('usbip_port')
                    ->required()
                    ->numeric()
                    ->default(3240),
            ]);
    }
}
