<?php

namespace App\Filament\Widgets;

use App\Models\ProcurementRequest as ModelsProcurementRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Database\Eloquent\Relations\Relation;
use Filament\Support\Icons\Heroicon;

class LatestRequests extends TableWidget
{
    use InteractsWithPageFilters;

    public function table(Table $table): Table
    {
        return $table
            // ->query(fn (): Builder => ModelsProcurementRequest::query())
            ->query(function (): Builder {
                $requestStatus = filled($this->pageFilters['requestStatus'] ?? null)
                    ? $this->pageFilters['requestStatus']
                    : null;

                $query = ModelsProcurementRequest::query()
                    ->when($requestStatus, fn ($q) => $q->where('status', $requestStatus))
                    ;

                return $query->latest();
            })
            ->columns([
                TextColumn::make('status')
                    ->badge()
                    ->icon(fn(string $state) => match ($state) {
                                        'pending' => Heroicon::OutlinedPaperAirplane,
                                        'approved' => Heroicon::Check,
                                        'rejected' => Heroicon::OutlinedXMark,
                                    })
                    ->color(fn(string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        default => 'warning',
                                    }),
                TextColumn::make('division.name')
                    ->searchable()
                    ->visible(fn ($record) => auth('web')->user()->isSuperAdmin()),
                TextColumn::make('requester.name')
                    ->label("Request Oleh")
                    ->sortable(),
                TextColumn::make('inventory.inventory_code')
                    ->label('Kode Barang')
                    ->formatStateUsing(function ($record) {
                        $code = $record->inventory->inventory_code;
                        $registrationNum = sprintf('%05d', $record->registration_number);
                        // $year = $record->registration_number;
                        $year = Carbon::parse($record->production_date)->year;
                        $product = $code . '-' . $registrationNum . '-' . $year;

                        return $product;
                    })
                    ->alignCenter()
                    ->searchable()
                    ->tooltip("Kode Barang - Nomor Registrasi - Tahun Pengadaan")
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->defaultPaginationPageOption(5)
            ->defaultSort('production_date', 'desc')
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
