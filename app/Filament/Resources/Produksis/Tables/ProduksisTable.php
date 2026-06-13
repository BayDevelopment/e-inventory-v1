<?php

namespace App\Filament\Resources\Produksis\Tables;

use App\Exports\ExcelExport;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ProduksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('barang.kode_barang')
                    ->label('Kode Barang')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('barang.nama_barang')
                    ->label('Barang Produksi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tanggal_produksi')
                    ->label('Tanggal Produksi')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jumlah_produksi')
                    ->label('Produksi')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('success'),

                TextColumn::make('jumlah_reject')
                    ->label('Reject')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => $state > 0 ? 'danger' : 'gray'),

                TextColumn::make('shift')
                    ->label('Shift')
                    ->badge()
                    ->formatStateUsing(fn($state) => ucfirst($state))
                    ->color(fn($state) => match ($state) {
                        'pagi' => 'success',
                        'siang' => 'warning',
                        'malam' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('user.name')
                    ->label('Operator')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('barang_id')
                    ->label('Barang')
                    ->relationship('barang', 'nama_barang')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('shift')
                    ->label('Shift')
                    ->options([
                        'pagi' => 'Pagi',
                        'siang' => 'Siang',
                        'malam' => 'Malam',
                    ]),

                Filter::make('tanggal_produksi')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_produksi', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_produksi', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('export_produksi')
                        ->label('Export Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function () {
                            $filename = 'produksi-' . now()->format('d-m-Y') . '.xlsx';
                            $data = [
                                ['Kode Barang', 'Barang Produksi', 'Tanggal Produksi', 'Produksi', 'Reject', 'Shift', 'Operator', 'Keterangan']
                            ];

                            foreach (\App\Models\Produksi::with(['barang', 'user'])->get() as $row) {
                                $data[] = [
                                    $row->barang?->kode_barang,
                                    $row->barang?->nama_barang,
                                    $row->tanggal_produksi?->format('d M Y'),
                                    $row->jumlah_produksi,
                                    $row->jumlah_reject,
                                    ucfirst($row->shift),
                                    $row->user?->name,
                                    $row->keterangan,
                                ];
                            }

                            $xlsx = \Shuchkin\SimpleXLSXGen::fromArray($data);

                            return response()->streamDownload(function () use ($xlsx) {
                                echo $xlsx->__toString();
                            }, $filename, [
                                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ]);
                        }),

                    EditAction::make()
                        ->visible(fn() => Auth::user()->isAdmin() || Auth::user()->isStaffGudang()),

                    DeleteAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus data?')
                        ->modalDescription('Data akan dipindahkan ke trash.')
                        ->successNotification(
                            Notification::make()
                                ->title('Berhasil')
                                ->body('Data berhasil dihapus')
                                ->success()
                        )
                        ->visible(fn() => Auth::user()->isAdmin()),
                ])
                    ->label('Aksi')
                    ->icon('heroicon-o-ellipsis-vertical')
                    ->button()
                    ->outlined()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
