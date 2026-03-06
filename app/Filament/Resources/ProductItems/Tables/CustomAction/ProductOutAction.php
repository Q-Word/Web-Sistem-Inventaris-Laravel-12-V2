<?php

namespace App\Filament\Resources\ProductItems\Tables\CustomAction;

use App\Filament\Resources\ProductItems\Schemas\ProductItemInfolist;
use App\Models\Cause;
use App\Models\Inventory;
use App\Models\ProductOut;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\DB;

class ProductOutAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'keluarkan';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Keluarkan')
            ->modalDescription('Apakah Anda yakin ingin mengeluarkan barang ini?')
            ->icon('heroicon-s-arrow-up-tray')
            ->color('primary')
            ->visible(fn($record) => $record->status == 'available')
            ->hidden(fn() => auth('web')->user()->hasRole('pegawai_divisi'))
            ->button()
            ->steps([
                Step::make("Detail")
                    ->schema(ProductItemInfolist::configure(Schema::make())->getComponents()),
                Step::make('Data Pengeluaran')
                    ->schema([
                        Select::make('cause_id')
                            ->native(false)
                            ->label('Alasan Keluar')
                            ->options(Cause::pluck('name', 'id'))
                            ->required(),

                        DatePicker::make('out_date')
                            ->label('Tanggal Keluar')
                            ->required(),

                        Textarea::make('deskripsi'),
                    ]),
                Step::make('Konfirmasi')
                    ->schema([
                        TextEntry::make('konfirmasi')
                            ->default('Apakah Anda yakin ingin mengeluarkan barang ini?')
                    ]),
            ])
            ->action(function ($record, array $data) {

                DB::transaction(function () use ($record, $data) {

                    $record->update([
                        'status' => 'unavailable',
                    ]);

                    ProductOut::create([
                        'user_id'         => auth()->id(),
                        'product_item_id' => $record->id,
                        'cause_id'        => $data['cause_id'],
                        'out_date'        => $data['out_date'],
                        'description'     => $data['deskripsi'],
                    ]);

                    $inventory = Inventory::where('id', $record->inventory_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $inventory) {
                        throw new \Exception('Inventory not found');
                    }

                    $inventory->stock = $inventory->stock - 1;
                    $inventory->save();
                });
            })
            ->requiresConfirmation()
            ->successNotification(
                Notification::make()
                    ->success()
                    ->title("Berhasil mengeluarkan barang")
                    ->body("Barang berhasil dikeluarkan dan tercatat di barang keluar (Product Out)")
            )
            ->modalWidth('2xl');
    }
}
