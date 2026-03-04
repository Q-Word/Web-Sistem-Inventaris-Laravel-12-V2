<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\ProcurementRequest;
use App\Models\ProductIn;
use App\Models\ProductItem;
use App\Models\ProductOut;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Session;

class ProductStat extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        //FILTER VARIABLE
        $startDate = filled($this->pageFilters['startDate'] ?? null)
            ? Carbon::parse($this->pageFilters['startDate'])
            : null;
        $endDate = filled($this->pageFilters['endDate'] ?? null)
            ? Carbon::parse($this->pageFilters['endDate'])
            : now();
        $productInventory = $this->pageFilters['productInventory'] ?? null;
        $requestStatus = $this->pageFilters['requestStatus'] ?? null;
        //FILTER VARIABLE


        $productQuery = ProductItem::query()
            ->when($startDate, fn ($q) => $q->where('production_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('production_date', '<=', $endDate));

        $totalProduct = $productQuery->count();
        $availableProduct = (clone $productQuery)->where('status', 'available')->count();
        $unavailableProduct = (clone $productQuery)->where('status', 'unavailable')->count();

        $inventoryQuery = Inventory::query()
            ->when(filled($productInventory), fn ($q) => $q->where('inventory_code', $productInventory))
            ->when($startDate, fn ($q) => $q->where('updated_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('updated_at', '<=', $endDate))
        ;
        $totalInventory = $inventoryQuery->count();
        $totalStock = $inventoryQuery->sum('stock');

        $requestQuery = ProcurementRequest::query()
            ->when(filled($requestStatus), fn ($q) => $q->where('status', $requestStatus));
        $requestTotal = $requestQuery->count();
        $requestPending = (clone $requestQuery)->where('status', 'pending')->count();
        $requestApproved = (clone $requestQuery)->where('status', 'approved')->count();
        $requestRejected = (clone $requestQuery)->where('status', 'rejected')->count();


        $ProductInQuery = ProductIn::query()
            ->when($startDate, fn ($q) => $q->where('in_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('in_date', '<=', $endDate));
        $totalProductIn = $ProductInQuery->count();
        $allProductIn = ProductIn::query()->count();

        $ProductOutQuery = ProductOut::query()
            ->when($startDate, fn ($q) => $q->where('out_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('out_date', '<=', $endDate));
        $totalProductOut = $ProductOutQuery->count();
        $allProductOut = ProductOut::query()->count();


        // Monthly sparkline data for the last 7 months
        $months = collect(range(6, 0))->map(fn (int $ago) => Carbon::now()->subMonths($ago)->startOfMonth());
        $monthlyProductIn = ProductIn::query()
            ->where('in_date', '>=', $months->first())
            ->get();
        $monthlyProductOut = ProductOut::query()
            ->where('out_date', '>=', $months->first())
            ->get();

        $productInChart = [];
        $productOutChart = [];
        $stockChart = [];

        foreach ($months as $month){
            $monthKey = $month->format('Y-m');

            $monthProductIns = $monthlyProductIn->filter(fn (ProductIn $pI): bool => $pI->in_date?->format('Y-m') === $monthKey);
            $monthProductInCount = $monthProductIns->count();

            $monthProductOuts = $monthlyProductOut->filter(fn (ProductOut $pO): bool => $pO->out_date?->format('Y-m') === $monthKey);
            $monthProductOutCount = $monthProductOuts->count();

            $monthStock = $monthProductInCount - $monthProductOutCount;

            $productInChart[] = $monthProductInCount > 0
                ? $monthProductInCount
                : 0;

            $productOutChart[] = $monthProductOutCount > 0
                ? $monthProductOutCount
                : 0;

            $stockChart[] = $monthStock > 0
                ? $monthStock
                : 0;
        }

        $randChart = Session::get('randChart');
        if (! $randChart) {
            $randChart = [];
            for ($i = 0; $i < 5; $i++) {
                $randChart[] = rand(1, 10);
            }
            Session::put('randChart', $randChart);
        }


        return [
            Stat::make('Barang Tersedia', $availableProduct)
                ->color(Color::Blue)
                ->description("Dari ". $totalProduct. " barang")
                ->chart($stockChart),
            Stat::make('Inventory', $totalInventory)
                ->color(Color::Emerald)
                ->description("Dengan Total Stok: ".$totalStock)
                ->chart($randChart),
            Stat::make("Request", $requestTotal)
                ->color(Color::Amber)
                ->description("Pending: " . $requestPending . " | Approved: " . $requestApproved . " | Rejected: " . $requestRejected)
                ->chart([
                    $requestPending,
                    $requestApproved,
                    $requestRejected,
                ]),

        ];
    }
}
