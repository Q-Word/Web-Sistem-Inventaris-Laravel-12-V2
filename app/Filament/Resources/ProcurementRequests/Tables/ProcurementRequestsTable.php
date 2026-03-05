<?php

namespace App\Filament\Resources\ProcurementRequests\Tables;

use App\Filament\Resources\ProcurementRequests\Tables\CustomAction\ApproveAction;
use App\Filament\Resources\ProcurementRequests\Tables\CustomAction\ResponseAction;
use Carbon\Carbon;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProcurementRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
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
                                    })
                    ->sortable(),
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
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('brand')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('size')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('material')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('production_date')
                    ->label('Tanggal Pengadaan')
                    ->date($format = 'd M Y')
                    ->sortable(),
                // TextColumn::make('nomor_pabrik')
                //     ->searchable(),
                // TextColumn::make('nomor_rangka')
                //     ->searchable(),
                // TextColumn::make('nomor_mesin')
                //     ->searchable(),
                // TextColumn::make('nomor_polisi')
                //     ->searchable(),
                // TextColumn::make('nomor_bpkb')
                //     ->searchable(),
                // TextColumn::make('source.name')
                //     ->searchable(),
                TextColumn::make('price')
                    ->label('Nominal Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 2, ',', '.'))
                    ->sortable(),
                TextColumn::make('approved_by')
                    ->numeric()
                    ->placeholder("-----")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('approved_at')
                    ->dateTime()
                    ->placeholder("-----")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordUrl(null)
            ->recordAction(ViewAction::class)
            ->filters([
                //
            ])
            ->recordActions([
                ResponseAction::make(),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
