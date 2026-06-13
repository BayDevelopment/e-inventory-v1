<?php

namespace App\Filament\Resources\Produksis;

use App\Filament\Resources\Produksis\Pages\CreateProduksi;
use App\Filament\Resources\Produksis\Pages\EditProduksi;
use App\Filament\Resources\Produksis\Pages\ListProduksis;
use App\Filament\Resources\Produksis\Schemas\ProduksiForm;
use App\Filament\Resources\Produksis\Tables\ProduksisTable;
use App\Models\Produksi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProduksiResource extends Resource
{
    protected static ?string $model = Produksi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $recordTitleAttribute = 'barang_id';

    // NEW ADD
    public static function canAccess(): bool
    {
        return Auth::user()->isAdmin() || Auth::user()->isStaffGudang();
    }

    public static function canCreate(): bool
    {
        return Auth::user()->isAdmin() || Auth::user()->isStaffGudang();
    }

    public static function canEdit($record): bool
    {
        return Auth::user()->isAdmin() || Auth::user()->isStaffGudang();
    }

    public static function canDelete($record): bool
    {
        return Auth::user()->isAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return Auth::user()->isAdmin();
    }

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
        return 1; // ganti angka sesuai urutan yang lo mau
    }
    public static function getModelLabel(): string
    {
        return 'Produksi';
    }
    public static function getPluralModelLabel(): string
    {
        return 'Produksi';
    }
    protected static ?string $navigationLabel = 'Produksi';
    // LAST ADD

    public static function form(Schema $schema): Schema
    {
        return ProduksiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProduksisTable::configure($table);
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
            'index' => ListProduksis::route('/'),
            'create' => CreateProduksi::route('/create'),
            'edit' => EditProduksi::route('/{record}/edit'),
        ];
    }
}
