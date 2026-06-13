<?php

namespace App\Filament\Resources\Produksis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ProduksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('barang_id')
                    ->label('Barang Produksi')
                    ->relationship('barang', 'nama_barang')
                    ->searchable()
                    ->preload()
                    ->required(),

                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),

                DatePicker::make('tanggal_produksi')
                    ->label('Tanggal Produksi')
                    ->required()
                    ->default(now())
                    ->maxDate(now()),

              TextInput::make('jumlah_produksi')
                    ->numeric()
                    ->required()
                    ->live(),

              TextInput::make('jumlah_reject')
                    ->numeric()
                    ->default(0)
                    ->live(),



                Select::make('shift')
                    ->label('Shift')
                    ->options([
                        'pagi' => 'Pagi',
                        'siang' => 'Siang',
                        'malam' => 'Malam',
                    ])
                    ->required(),

              Placeholder::make('hasil_bersih')
                    ->label('Hasil Produksi Bersih')
                    ->content(function (Get $get) {

                        $produksi = (int) ($get('jumlah_produksi') ?? 0);
                        $reject   = (int) ($get('jumlah_reject') ?? 0);

                        return ($produksi - $reject) . ' pcs';
                    }),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
