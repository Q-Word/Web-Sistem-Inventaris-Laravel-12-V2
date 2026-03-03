<?php

namespace App\Filament\Resources\ProcurementRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;

class ProcurementRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section::make()
                //     ->columnSpanFull()
                //     ->schema([
                //         Select::make('division_id')
                //             ->relationship('division', 'name'),
                //     ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 3,
                                'lg' => 3
                            ])
                            ->schema([
                                Select::make('inventory_id')
                                    ->native(false)
                                    ->relationship('inventory', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->getOptionLabelFromRecordUsing(fn($record) => $record->inventory_code . ' : ' . $record->name)
                                    ->required(),
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('registration_number')
                                    ->required()
                                    ->numeric(),
                            ]),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                TextInput::make('brand')
                                    ->required(),
                                TextInput::make('type')
                                    ->required(),
                            ]),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 3,
                                'lg' => 3
                            ])
                            ->schema([
                                TextInput::make('size')
                                    ->required(),
                                TextInput::make('material')
                                    ->required(),
                                DatePicker::make('production_date')
                                    ->required(),
                            ]),
                    ]),
                Section::make('Khusus Kendaraan')
                    ->columnSpanFull()
                    ->collapsed()
                    ->schema([
                        TextInput::make('nomor_pabrik'),
                        TextInput::make('nomor_rangka'),
                        TextInput::make('nomor_mesin'),
                        TextInput::make('nomor_polisi'),
                        TextInput::make('nomor_bpkb'),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                Select::make('source_id')
                                    ->native(false)
                                    ->preload()
                                    ->searchable()
                                    ->relationship('source', 'name')
                                    ->required(),
                                TextInput::make('price')
                                    ->required()
                                    ->prefix('Rp ')
                                    ->placeholder('x.xxx.xxx')
                                    ->formatStateUsing(fn($state) => $state ? number_format($state, 0, ',', '.') : '')
                                    ->dehydrateStateUsing(fn($state) => $state ? str_replace(['.', ','], ['', '.'], $state) : null),
                            ]),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description'),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->columns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 2
                    ])
                    ->schema([
                        TextInput::make('request_by')
                            ->default(auth()->id())
                            ->required()
                            ->numeric()
                            ->visible(fn () => auth()->user()->isSuperAdmin()),
                        Select::make('status')
                            ->native(false)
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected'
                            ])
                            ->default('pending')
                            ->required()
                            ->visible(fn () => auth()->user()->isSuperAdmin()),
                        TextInput::make('approved_by')
                            ->numeric()
                            ->visible(fn () => auth()->user()->isSuperAdmin()),
                        DateTimePicker::make('approved_at')
                            ->visible(fn () => auth()->user()->isSuperAdmin()),
                        Textarea::make('rejection_reason')
                            ->columnSpanFull()
                            ->visible(fn () => auth()->user()->isSuperAdmin()),
                    ])

            ]);
    }
}
