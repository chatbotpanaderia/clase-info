<?php

namespace App\Filament\Resources\Academicos;

use App\Filament\Resources\Academicos\Pages\CreateAcademico;
use App\Filament\Resources\Academicos\Pages\EditAcademico;
use App\Filament\Resources\Academicos\Pages\ListAcademicos;
use App\Filament\Resources\Academicos\Schemas\AcademicoForm;
use App\Filament\Resources\Academicos\Tables\AcademicosTable;
use App\Models\Academico;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicoResource extends Resource
{
    protected static ?string $model = Academico::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'materia';

    public static function form(Schema $schema): Schema
    {
        return AcademicoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicosTable::configure($table);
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
            'index' => ListAcademicos::route('/'),
            'create' => CreateAcademico::route('/create'),
            'edit' => EditAcademico::route('/{record}/edit'),
        ];
    }
}
