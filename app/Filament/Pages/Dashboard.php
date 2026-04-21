<?php

namespace App\Filament\Pages;

// use App\Filament\Widgets\LogProductStat;

use App\Filament\Widgets\LatestRequests;
use App\Filament\Widgets\ProductStat;
use App\Models\Inventory;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use App\Filament\Widgets\ProductInOutChart;
use App\Models\ProcurementRequest;
use BackedEnum;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'my-dashboard';

    protected static ?string $title = 'My Dashboard';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 1;
    public static function getNavigationBadge(): ?string
    {
        return ProcurementRequest::where('status', 'pending')->count() > 0 ? ProcurementRequest::where('status', 'pending')->count() : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
    // protected string $view = 'filament.pages.dashboard';

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('startDate')
                            ->maxDate(fn (Get $get) => $get('endDate') ?: now()),
                        DatePicker::make('endDate')
                            ->minDate(fn (Get $get) => $get('startDate') ?: now())
                            ->maxDate(now()),
                        Select::make('productInventory')
                            ->searchable()
                            ->options(fn () => Inventory::pluck('inventory_code', 'inventory_code')->unique()->all())
                            // ->native(false)
                            // ->relationship('inventory', 'name')
                            // ->searchable()
                            ->preload()
                            // ->getOptionLabelFromRecordUsing(fn($record) => $record->inventory_code . ' : ' . $record->name)
                            ,
                        Select::make('requestStatus')
                            ->searchable()
                            ->preload()
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                    ])
            ])
        ;
    }

    public function getWidgets(): array
    {
        return [
            // AccountWidget::make(),
            ProductStat::class,
            ProductInOutChart::class,
            LatestRequests::class,
            // LogProductStat::class,
        ];
    }
}
