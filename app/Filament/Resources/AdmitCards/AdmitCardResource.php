<?php

namespace App\Filament\Resources\AdmitCards;

use App\Filament\Resources\AdmitCards\Pages\ListAdmitCards;
use App\Filament\Resources\AdmitCards\Pages\ViewAdmitCard;
use App\Filament\Resources\AdmitCards\Schemas\AdmitCardInfolist;
use App\Filament\Resources\AdmitCards\Tables\AdmitCardsTable;
use App\Models\Enrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AdmitCardResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static string|UnitEnum|null $navigationGroup = 'Examination';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Identification;

    protected static ?string $navigationLabel = 'Admit Cards';

    protected static ?string $modelLabel = 'Admit Card';

    protected static ?string $pluralModelLabel = 'Admit Cards';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'roll_number';

    public static function infolist(Schema $schema): Schema
    {
        return AdmitCardInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdmitCardsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'user.profile',
            'exam',
            'intake',
            'site',
            'type',
            'payment',
            'attendanceMarkedBy',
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
            'index' => ListAdmitCards::route('/'),
            'view' => ViewAdmitCard::route('/{record}'),
        ];
    }
}
