<?php

namespace App\Filament\Resources\ProcurementRequests\Pages;

use App\Filament\Resources\ProcurementRequests\ProcurementRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProcurementRequest extends CreateRecord
{
    protected static string $resource = ProcurementRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['request_by'] = $data['request_by'] ?? auth()->id();

        return $data;
    }
}
