<?php

namespace App\Filament\Resources\Aspirantes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AspiranteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre completo'),
                TextInput::make('correo'),
                TextInput::make('pregunta'),
                TextInput::make('respuesta'),
                TextInput::make('telefono')
                    ->tel(),
            ]);
    }
}
