<?php

namespace App\Filament\Resources\Nodes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NodeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('hostname')
                    ->placeholder('-'),
                TextEntry::make('ip_address'),
                TextEntry::make('ssh_port')
                    ->numeric(),
                TextEntry::make('usbip_port')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
