<?php

namespace App\Filament\Resources\ProcurementRequests;

use App\Filament\Resources\ProcurementRequests\Pages\CreateProcurementRequest;
use App\Filament\Resources\ProcurementRequests\Pages\EditProcurementRequest;
use App\Filament\Resources\ProcurementRequests\Pages\ListProcurementRequests;
use App\Filament\Resources\ProcurementRequests\Schemas\ProcurementRequestForm;
use App\Filament\Resources\ProcurementRequests\Schemas\ProcurementRequestInfolist;
use App\Filament\Resources\ProcurementRequests\Tables\ProcurementRequestsTable;
use App\Models\ProcurementRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProcurementRequestResource extends Resource
{
    protected static ?string $model = ProcurementRequest::class;

    protected static ?string $navigationLabel = 'Request Pengadaan';

    protected static string | UnitEnum | null $navigationGroup = 'Request';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static ?string $recordTitleAttribute = 'status';

    public static function infolist(Schema $schema): Schema
    {
        return ProcurementRequestInfolist::configure($schema);
    }

    public static function form(Schema $schema): Schema
    {
        return ProcurementRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementRequestsTable::configure($table);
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
            'index' => ListProcurementRequests::route('/'),
            'create' => CreateProcurementRequest::route('/create'),
            'edit' => EditProcurementRequest::route('/{record}/edit'),
        ];
    }
}
