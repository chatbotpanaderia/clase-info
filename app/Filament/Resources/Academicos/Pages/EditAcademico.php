<?php

namespace App\Filament\Resources\Academicos\Pages;

use App\Filament\Resources\Academicos\AcademicoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademico extends EditRecord
{
    protected static string $resource = AcademicoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
