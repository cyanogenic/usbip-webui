<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('vid')
                    ->required(),
                TextInput::make('pid')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                TextInput::make('node_id')
                    ->required()
                    ->numeric(),
                TextInput::make('busid')
                    ->required(),
            ]);
    }
}
