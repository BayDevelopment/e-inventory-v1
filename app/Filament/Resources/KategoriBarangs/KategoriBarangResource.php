<?php

namespace App\Filament\Resources\KategoriBarangs;

use App\Filament\Resources\KategoriBarangs\Pages\CreateKategoriBarang;
use App\Filament\Resources\KategoriBarangs\Pages\EditKategoriBarang;
use App\Filament\Resources\KategoriBarangs\Pages\ListKategoriBarangs;
use App\Filament\Resources\KategoriBarangs\Schemas\KategoriBarangForm;
use App\Filament\Resources\KategoriBarangs\Tables\KategoriBarangsTable;
use App\Models\KategoriBarang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class KategoriBarangResource extends Resource
{
    protected static ?string $model = KategoriBarang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'nama_kategori';

    // NEW ADD
    public static function canAccess(): bool
    {
        return Auth::user()->isAdmin() || Auth::user()->isStaffGudang();
    }

    public static function canCreate(): bool
    {
        return Auth::user()->isAdmin();
    }

    public static function canEdit($record): bool
    {
        return Auth::user()->isAdmin();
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
        return 'Master Data';
    }
    public static function getNavigationSort(): ?int
    {
        return 3; // ganti angka sesuai urutan yang lo mau
    }
    public static function getModelLabel(): string
    {
        return 'Kategori Barang';
    }
    public static function getPluralModelLabel(): string
    {
        return 'Kategori Barang';
    }
    protected static ?string $navigationLabel = 'Kategori Barang';
    // LAST ADD

    public static function form(Schema $schema): Schema
    {
        return KategoriBarangForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriBarangsTable::configure($table);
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
            'index' => ListKategoriBarangs::route('/'),
            'create' => CreateKategoriBarang::route('/create'),
            'edit' => EditKategoriBarang::route('/{record}/edit'),
        ];
    }
}
