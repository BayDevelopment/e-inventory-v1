<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->label('Kode Barang')
                    ->placeholder('Otomatis dibuat oleh sistem')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Kode barang akan dibuat otomatis saat data disimpan.'),

                TextInput::make('nama_barang')
                    ->label('Nama Barang')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Masukkan nama barang'),

                Select::make('kategori_barang_id')
                    ->label('Kategori Barang')
                    ->relationship('kategoriBarang', 'nama_kategori')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('satuan_id')
                    ->label('Satuan')
                    ->relationship('satuan', 'nama_satuan')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('stok')
                    ->label('Stok Awal')
                    ->numeric()
                    ->default(0)
                    ->required(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
