<?php

namespace App\Filament\Resources\BarangKeluars\Tables;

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

class BarangKeluarsTable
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

                TextColumn::make('jumlah_keluar')
                    ->label('Jumlah Keluar')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('danger')
                    ->suffix(' pcs'),

                TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn($record) => $record->tujuan),

                TextColumn::make('tanggal_keluar')
                    ->label('Tanggal Keluar')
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

                Filter::make('tanggal_keluar')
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
                                fn(Builder $query, $date) =>
                                $query->whereDate('tanggal_keluar', '>=', $date)
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date) =>
                                $query->whereDate('tanggal_keluar', '<=', $date)
                            );
                    }),
            ])
            ->defaultSort('tanggal_keluar', 'desc')
            ->recordActions([
                ActionGroup::make([

                    Action::make('export_barang_keluar')
                        ->label('Export Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function () {
                            $filename = 'barang-keluar-' . now()->format('d-m-Y') . '.xlsx';
                            $data = [
                                ['Kode Barang', 'Nama Barang', 'Jumlah Keluar', 'Tujuan', 'Tanggal Keluar', 'Petugas', 'Keterangan']
                            ];

                            foreach (\App\Models\BarangKeluar::with(['barang', 'user'])->get() as $row) {
                                $data[] = [
                                    $row->barang?->kode_barang,
                                    $row->barang?->nama_barang,
                                    $row->jumlah_keluar,
                                    $row->tujuan,
                                    $row->tanggal_keluar?->format('d M Y'),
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
