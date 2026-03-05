<?php

namespace App\Filament\Resources\ProcurementRequests\Pages;

use App\Filament\Resources\ProcurementRequests\ProcurementRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListProcurementRequests extends ListRecords
{
    protected static string $resource = ProcurementRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make()->query(fn ($query) => $query->where('status', 'pending')
            ),
            'approved' => Tab::make()->query(fn ($query) => $query->where('status', 'approved')
            ),
            'rejected' => Tab::make()->query(fn ($query) => $query->where('status', 'rejected')
            ),
            'null' => Tab::make('All'),
        ];
    }
}
