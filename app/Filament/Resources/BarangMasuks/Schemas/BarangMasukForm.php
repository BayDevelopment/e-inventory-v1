<?php

namespace App\Filament\Resources\BarangMasuks\Schemas;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Produksi;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class BarangMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('produksi_id')
                    ->label('Produksi')
                    ->relationship('produksi', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) =>
                        'PRD-' . str_pad($record->id, 4, '0', STR_PAD_LEFT)
                        . ' | ' . $record->barang?->nama_barang
                        . ' | Bersih: ' . (($record->jumlah_produksi ?? 0) - ($record->jumlah_reject ?? 0)) . ' pcs'
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->nullable(),

                Select::make('barang_id')
                    ->label('Barang')
                    ->options(function (Get $get) {
                        $produksi = Produksi::find($get('produksi_id'));

                        if ($produksi) {
                            return Barang::where('id', $produksi->barang_id)
                                ->pluck('nama_barang', 'id');
                        }

                        return Barang::pluck('nama_barang', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->required(),

                Placeholder::make('sisa_produksi')
                    ->label('Sisa Hasil Produksi')
                    ->content(function (Get $get) {
                        $produksi = Produksi::find($get('produksi_id'));

                        if (! $produksi) {
                            return '-';
                        }

                        $hasilBersih = (int) $produksi->jumlah_produksi - (int) $produksi->jumlah_reject;

                        $sudahMasuk = BarangMasuk::where('produksi_id', $produksi->id)
                            ->sum('jumlah_masuk');

                        $sisa = $hasilBersih - $sudahMasuk;

                        return number_format($sisa) . ' pcs';
                    }),

                Hidden::make('user_id')
                    ->default(fn () => Auth::id())
                    ->required(),

                DatePicker::make('tanggal_masuk')
                    ->label('Tanggal Masuk')
                    ->default(now())
                    ->required()
                    ->maxDate(now())
                    ->native(false),

                TextInput::make('jumlah_masuk')
                    ->label('Jumlah Masuk')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->live()
                    ->rules([
                        function (Get $get) {
                            return function (string $attribute, $value, \Closure $fail) use ($get) {
                                $produksi = Produksi::find($get('produksi_id'));

                                if (! $produksi) {
                                    return;
                                }

                                $hasilBersih = (int) $produksi->jumlah_produksi - (int) $produksi->jumlah_reject;

                                $sudahMasuk = BarangMasuk::where('produksi_id', $produksi->id)
                                    ->sum('jumlah_masuk');

                                $sisa = $hasilBersih - $sudahMasuk;

                                if ((int) $value > $sisa) {
                                    $fail("Jumlah masuk tidak boleh melebihi sisa hasil produksi. Sisa saat ini {$sisa} pcs.");
                                }
                            };
                        },
                    ])
                    ->suffix('pcs'),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Contoh: Barang masuk dari hasil produksi.')
                    ->nullable(),
            ])
            ->columns(2);
    }
}
