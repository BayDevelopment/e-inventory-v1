<?php

namespace App\Filament\Resources\BarangKeluars\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class BarangKeluarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('barang_id')
                    ->label('Barang')
                    ->relationship('barang', 'nama_barang')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live(),

                Placeholder::make('stok_saat_ini')
                    ->label('Stok Saat Ini')
                    ->content(function (Get $get) {
                        $barang = \App\Models\Barang::find($get('barang_id'));

                        return $barang
                            ? number_format($barang->stok) . ' pcs'
                            : '-';
                    }),

                Hidden::make('user_id')
                    ->default(fn() => Auth::id())
                    ->required(),

                DatePicker::make('tanggal_keluar')
                    ->label('Tanggal Keluar')
                    ->default(now())
                    ->required()
                    ->maxDate(now())
                    ->native(false),

                TextInput::make('jumlah_keluar')
                    ->label('Jumlah Keluar')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->live()
                    ->rules([
                        function (Get $get) {
                            return function (string $attribute, $value, \Closure $fail) use ($get) {
                                $barang = \App\Models\Barang::find($get('barang_id'));

                                if (! $barang) {
                                    return;
                                }

                                if ((int) $value > $barang->stok) {
                                    $fail('Jumlah keluar tidak boleh melebihi stok saat ini.');
                                }
                            };
                        },
                    ])
                    ->suffix('pcs'),

                TextInput::make('tujuan')
                    ->label('Tujuan')
                    ->maxLength(255)
                    ->placeholder('Contoh: PT Maju Jaya / Toko Berkah / Customer')
                    ->nullable(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Contoh: Pengiriman barang ke pelanggan.')
                    ->nullable(),
            ])
            ->columns(2);
    }
}
