<?php

namespace App\Filament\Resources\ProductItems\Tables;

use App\Filament\Resources\ProductItems\Tables\CustomAction\ProductOutAction;
use App\Models\Division;
use Carbon\Carbon;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Filters\QueryBuilder\Constraints\TextConstraint;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Colors\Color;

class ProductItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('inventory_id')
                //     ->numeric()
                //     ->sortable(),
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
                    ->label('Nama')
                    ->alignCenter()
                    ->searchable()
                    ->tooltip(function ($record){
                        $brand = $record->brand ?? '-';
                        $type = $record->type ?? '-';
                        return 'Merk: '.$brand . ' - Tipe: ' . $type;
                    }),
                // TextColumn::make('registration_number')
                //     ->label('Nomor Registrasi')
                //     ->alignCenter()
                //     ->searchable()
                //     ->formatStateUsing(function ($state, $record) {
                //         return sprintf('%05d', $state);
                //     })
                //     ->sortable(),
                TextColumn::make('brand')
                    ->label('Merk - Tipe')
                    ->alignCenter()
                    ->searchable()
                    ->formatStateUsing(function ($state, $record) {
                        $brand = $record->brand ?? '-';
                        $type = $record->type ?? '-';
                        return $brand . ' - ' . $type;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('size')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('material')
                    ->alignCenter()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('production_date')
                    ->label('Tanggal Pengadaan')
                    ->alignCenter()
                    ->date($format = 'd M Y')
                    ->sortable(),
                TextColumn::make('source.name')
                    ->label('Sumber Barang')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Nominal Harga')
                    ->alignCenter()
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 2, ',', '.'))
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->html()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Status')
                    ->alignCenter()
                    ->badge()
                    ->color(function ($record) {
                        switch ($record->status) {
                            case 'available':
                                return Color::Green;
                            case 'unavailable':
                                return Color::Red;
                            default:
                                return Color::Gray;
                        }
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordUrl(null)
            ->recordAction(ViewAction::class)
            // ->deferFilters()
            ->filters([
                Filter::make("Tanggal Pengadaan")
                    ->schema([
                         Grid::make()
                            ->columnSpanFull()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                DatePicker::make('from')
                                    ->label("Dari"),
                                DatePicker::make('to')
                                    ->label("Sampai"),
                            ]),

                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('production_date', '>=', $date)
                            )
                            ->when(
                                $data['to'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('production_date', '<=', $date)
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if (! empty($data['from'])) {
                            $indicators[] = 'Dari: '. Carbon::parse($data['from'])->toFormattedDateString();
                        }
                        if (! empty($data['to'])) {
                            $indicators[] = 'Sampai: '. Carbon::parse($data['to'])->toFormattedDateString();
                        }
                        return $indicators;
                    }),
                QueryBuilder::make('query-builder')
                    ->constraints([
                        TextConstraint::make('inventory.inventory_code')
                            ->label('Kode Barang'),
                        TextConstraint::make('name')
                            ->label('Nama'),
                    ])
                    ->constraintPickerColumns(2),
                TrashedFilter::make('Deleted Records'),
                SelectFilter::make('division_id')
                    ->label('Filter Division')
                    ->options(Division::pluck('name', 'id'))
                    ->visible(fn () => auth('web')->user()->isSuperAdmin()),
            ], layout: FiltersLayout::AboveContentCollapsible)
            ->filtersFormSchema(fn (array $filters): array =>[
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        $filters['Tanggal Pengadaan'],
                        $filters['query-builder'],
                    ]),
                Section::make()
                    ->collapsed()
                    ->columns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 2
                    ])
                    ->columnSpanFull()
                    ->schema([
                        $filters['Deleted Records'],

                        // $filters['division_id'],
                    ])
            ])
            ->persistFiltersInSession(false)
            ->defaultSort('production_date', 'desc')
            ->recordActions([
                ProductOutAction::make(),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
