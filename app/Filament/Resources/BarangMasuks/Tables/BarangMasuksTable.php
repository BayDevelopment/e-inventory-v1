<?php

namespace App\Filament\Resources\BarangMasuks\Tables;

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

class BarangMasuksTable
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
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jumlah_masuk')
                    ->label('Jumlah Masuk')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->suffix(' pcs'),

                TextColumn::make('tanggal_masuk')
                    ->label('Tanggal Masuk')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Petugas')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->keterangan)
                    ->toggleable(),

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

                Filter::make('tanggal_masuk')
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
                                fn(Builder $query, $date) => $query->whereDate('tanggal_masuk', '>=', $date)
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date) => $query->whereDate('tanggal_masuk', '<=', $date)
                            );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('export_barang_masuk')
                        ->label('Export Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function () {
                            $filename = 'barang-masuk-' . now()->format('d-m-Y') . '.xlsx';
                            $data = [
                                ['Kode Barang', 'Nama Barang', 'Jumlah Masuk', 'Tanggal Masuk', 'Petugas', 'Keterangan']
                            ];

                            foreach (\App\Models\BarangMasuk::with(['barang', 'user'])->get() as $row) {
                                $data[] = [
                                    $row->barang?->kode_barang,
                                    $row->barang?->nama_barang,
                                    $row->jumlah_masuk,
                                    $row->tanggal_masuk?->format('d M Y'),
                                    $row->user?->name,
                                    $row->keterangan,
                                ];
                            }

                            $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_');
                            \Shuchkin\SimpleXLSXGen::fromArray($data)->saveAs($tempFile);

                            return response()->download($tempFile, $filename, [
                                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ])->deleteFileAfterSend(true);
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
