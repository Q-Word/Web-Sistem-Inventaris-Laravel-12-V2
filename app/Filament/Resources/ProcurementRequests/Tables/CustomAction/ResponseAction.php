<?php

namespace App\Filament\Resources\ProcurementRequests\Tables\CustomAction;

use App\Filament\Resources\ProcurementRequests\Schemas\ProcurementRequestInfolist;
use App\Services\ProcurementRequestService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use App\Models\User;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Support\Facades\Auth;

class ResponseAction extends Action
{
    protected function getSuccessNotification($record): Notification
    {
        return match($record->status) {
            'approved' => Notification::make()
                ->success()
                ->title('Request barang berhasil disetujui')
                ->body('Barang berhasil disetujui dan tercatat di daftar barang (Product Item)'),
            'rejected' => Notification::make()
                ->warning()
                ->title('Request barang ditolak')
                ->body('Status transaksi telah diubah menjadi ditolak.'),
            default => Notification::make()
                ->info()
                ->title('Status diperbarui')
                ->body('Status request telah diperbarui.'),
        };
    }

    public static function getDefaultName(): ?string
    {
        return 'response';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label("Response")
            ->icon(Heroicon::OutlinedInbox)
            ->color(Color::Emerald)
            ->button()
            ->visible(fn($record) => $record->status == 'pending')
            ->hidden(fn() => Auth::user()->hasRole('pegawai_divisi'))
            ->steps([
                Step::make("Detail")
                    ->schema(ProcurementRequestInfolist::configure(Schema::make())->getComponents()),
                Step::make("Response")
                    ->schema([
                        Section::make()
                            ->columnSpanFull()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                TextEntry::make('requester.name')
                                    ->label('Request Oleh')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('approver.name')
                                    ->label('Response Oleh')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel()
                                    ->formatStateUsing(function ($state, $record) {
                                        return $state ?? Auth::user()->name;
                                    })
                            ]),
                        Section::make()
                            ->columnSpanFull()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                Select::make('status')
                                    ->native(false)
                                    ->options([
                                        'pending' => 'Pending',
                                        'approved' => 'Approved',
                                        'rejected' => 'Rejected'
                                    ])
                                    ->default('pending')
                                    ->required(),
                                // TextInput::make('approved_by')
                                //     ->numeric(),
                                DateTimePicker::make('approved_at'),
                                Textarea::make('rejection_reason')
                                    ->columnSpanFull(),
                            ])
                    ]),
                Step::make("Konfirmasi")
                    ->schema([
                        //
                    ])
            ])
            ->action(function ($record, array $data){
                $service = new ProcurementRequestService();

                if ($data['status'] === 'approved') {
                    $service->approve($record, $data);
                } elseif ($data['status'] === 'rejected') {
                    $service->reject($record, $data);
                }
            })
            ->requiresConfirmation()
            ->successNotification(
                fn($action, $record) => $this->getSuccessNotification($record)
            )
            ->modalWidth('4xl')
            ;
    }
}
