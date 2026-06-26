<?php

namespace App\Filament\Resources\LoginLogs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LoginLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('ip_address')
                    ->required(),
                Textarea::make('user_agent')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required(),
            ]);
    }
}
