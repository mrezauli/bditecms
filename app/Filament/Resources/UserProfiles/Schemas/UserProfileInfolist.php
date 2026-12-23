<?php

namespace App\Filament\Resources\UserProfiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserProfileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('Name')->copyable()->placeholder('-'),
            TextEntry::make('email')->label('Email address')->email(),
            TextEntry::make('role')->label('Role'),
            TextEntry::make('created_at')->dateTime()->placeholder('-'),
            TextEntry::make('updated_at')->dateTime()->placeholder('-'),
        ]);
    }
}
