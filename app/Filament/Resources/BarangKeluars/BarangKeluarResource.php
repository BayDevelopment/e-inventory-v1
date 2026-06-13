<?php

namespace App\Filament\Resources\BarangKeluars;

use App\Filament\Resources\BarangKeluars\Pages\CreateBarangKeluar;
use App\Filament\Resources\BarangKeluars\Pages\EditBarangKeluar;
use App\Filament\Resources\BarangKeluars\Pages\ListBarangKeluars;
use App\Filament\Resources\BarangKeluars\Schemas\BarangKeluarForm;
use App\Filament\Resources\BarangKeluars\Tables\BarangKeluarsTable;
use App\Models\BarangKeluar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BarangKeluarResource extends Resource
{
    protected static ?string $model = BarangKeluar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'barang_id';

    // NEW ADD
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    public static function getNavigationGroup(): ?string
    {
        return 'Transaksi';
    }
    public static function getNavigationSort(): ?int
    {
        return 3; // ganti angka sesuai urutan yang lo mau
    }
    public static function getModelLabel(): string
    {
        return 'Barang Keluar';
    }
    public static function getPluralModelLabel(): string
    {
        return 'Barang Keluar';
    }
    protected static ?string $navigationLabel = 'Barang Keluar';
    // LAST ADD

    public static function form(Schema $schema): Schema
    {
        return BarangKeluarForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BarangKeluarsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBarangKeluars::route('/'),
            'create' => CreateBarangKeluar::route('/create'),
            'edit' => EditBarangKeluar::route('/{record}/edit'),
        ];
    }
}
