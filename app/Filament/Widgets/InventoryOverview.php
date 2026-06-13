<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Produksi;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Barang', Barang::count())
                ->description('Data master barang')
                ->icon('heroicon-o-cube')
                ->color('info'),

            Stat::make('Total Produksi', Produksi::sum('jumlah_produksi'))
                ->description('Seluruh produksi')
                ->icon('heroicon-o-cog-6-tooth')
                ->color('success'),

            Stat::make('Barang Masuk', BarangMasuk::sum('jumlah_masuk'))
                ->description('Total barang masuk')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success'),

            Stat::make('Barang Keluar', BarangKeluar::sum('jumlah_keluar'))
                ->description('Total barang keluar')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('danger'),

            Stat::make('Jumlah Staff', User::where('role', 'staff_gudang')->count())
                ->description('Total Staff Gudang')
                ->icon('heroicon-o-users')
                ->color('warning'),
        ];
    }
}
