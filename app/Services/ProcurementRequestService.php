<?php

namespace App\Services;

use App\Models\ProcurementRequest;
use App\Models\ProductItem;
use App\Models\ProductIn;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProcurementRequestService
{
    /**
     * Approve procurement request and create product item
     * 
     * @param ProcurementRequest $procurementRequest
     * @param array $data
     * @return ProcurementRequest
     * @throws \Exception
     */
    public function approve(ProcurementRequest $procurementRequest, array $data): ProcurementRequest
    {
        return DB::transaction(function () use ($procurementRequest, $data) {
            // Create ProductItem from ProcurementRequest
            $productItem = ProductItem::create([
                'inventory_id' => $procurementRequest->inventory_id,
                'division_id' => $procurementRequest->division_id,
                'name' => $procurementRequest->name,
                'registration_number' => $procurementRequest->registration_number,
                'brand' => $procurementRequest->brand,
                'type' => $procurementRequest->type,
                'size' => $procurementRequest->size,
                'material' => $procurementRequest->material,
                'production_date' => $procurementRequest->production_date,
                'nomor_pabrik' => $procurementRequest->nomor_pabrik,
                'nomor_rangka' => $procurementRequest->nomor_rangka,
                'nomor_mesin' => $procurementRequest->nomor_mesin,
                'nomor_polisi' => $procurementRequest->nomor_polisi,
                'nomor_bpkb' => $procurementRequest->nomor_bpkb,
                'source_id' => $procurementRequest->source_id,
                'price' => $procurementRequest->price,
                'description' => $procurementRequest->description,
                'status' => 'available',
            ]);

            // Create ProductIn record
            ProductIn::create([
                'user_id' => Auth::id(),
                'product_item_id' => $productItem->id,
                'source_id' => $procurementRequest->source_id,
                'in_date' => $procurementRequest->production_date,
                'description' => $procurementRequest->description,
                'division_id' => $procurementRequest->division_id,
            ]);

            // Lock and update inventory stock
            $inventory = Inventory::where('id', $procurementRequest->inventory_id)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                throw new \Exception('Inventory not found');
            }

            $inventory->stock = $inventory->stock + 1;
            $inventory->save();

            // Update procurement request
            $procurementRequest->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => $data['approved_at'] ?? Carbon::now(),
            ]);

            return $procurementRequest;
        });
    }

    /**
     * Reject procurement request
     * 
     * @param ProcurementRequest $procurementRequest
     * @param array $data
     * @return ProcurementRequest
     */
    public function reject(ProcurementRequest $procurementRequest, array $data): ProcurementRequest
    {
        return $procurementRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now(),
            'rejection_reason' => $data['rejection_reason'],
        ]) ? $procurementRequest->fresh() : $procurementRequest;
    }
}
