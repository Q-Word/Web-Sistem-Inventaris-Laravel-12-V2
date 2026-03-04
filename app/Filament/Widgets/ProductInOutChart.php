<?php

namespace App\Filament\Widgets;

use App\Models\ProductIn;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;
use App\Models\ProductOut;

class ProductInOutChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Product In/Out Chart';


    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $startDate = filled($this->pageFilters['startDate'] ?? null)
            ? Carbon::parse($this->pageFilters['startDate'])->startOfMonth()
            : Carbon::now()->subMonths(11)->startOfMonth();
        $endDate = filled($this->pageFilters['endDate'] ?? null)
            ? Carbon::parse($this->pageFilters['endDate'])->endOfMonth()
            : now();
        $productInventory = $this->pageFilters['productInventory'] ?? null;


        $months = collect();
        $cursor = $startDate->copy();

        while ($cursor->lte($endDate)) {
            $months->push($cursor->copy());
            $cursor->addMonth();
        }

        $productIns = ProductIn::query()
            ->where('in_date', '>=', $startDate)
            ->where('in_date', '<=', $endDate)
            ->when(filled($productInventory),
                fn ($q) => $q->whereHas('productItem', function ($query) use ($productInventory) {
                    $query->whereHas('inventory', function ($query) use ($productInventory) {
                        $query->where('inventory_code', $productInventory);
                    });
                })
            )
            ->get()
            ->groupBy(fn (ProductIn $productIn): string => $productIn->in_date?->format('Y-m') ?? '' )
            ->map(fn ($group) => $group->count())
        ;
        $productOuts = ProductOut::query()
            ->where('out_date', '>=', $startDate)
            ->where('out_date', '<=', $endDate)
            ->when(filled($productInventory),
                fn ($q) => $q->whereHas('productItem', function ($query) use ($productInventory) {
                    $query->whereHas('inventory', function ($query) use ($productInventory) {
                        $query->where('inventory_code', $productInventory);
                    });
                })
            )
            ->get()
            ->groupBy(fn (ProductOut $productOut): string => $productOut->out_date?->format('Y-m') ?? '' )
            ->map(fn ($group) => $group->count())
        ;

        $labels = [];
        $dataIn = [];
        $dataOut = [];

        foreach ($months as $month) {
            $labels[] = $month->format('M Y');
            $dataIn[] = $productIns->get($month->format('Y-m'), 0);
            $dataOut[] = $productOuts->get($month->format('Y-m'), 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Product',
                    'data' => $dataIn,
                    'fill' => 'start',
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                ],
                [
                    'label' => 'Old Product',
                    'data' => $dataOut,
                    'borderColor' => '#c53d22',
                    'backgroundColor' => 'rgba(197, 91, 34, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }
}
