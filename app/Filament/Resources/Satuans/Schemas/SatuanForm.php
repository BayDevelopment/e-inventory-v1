<?php

namespace App\Filament\Resources\Satuans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SatuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Satuan')
                    ->description('Masukkan data satuan barang.')
                    ->schema([
                        TextInput::make('nama_satuan')
                            ->label('Nama Satuan')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Contoh: PCS, Box, Kg, Liter')
                            ->columnSpanFull(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('Masukkan keterangan satuan (opsional)')
                            ->rows(4)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}
