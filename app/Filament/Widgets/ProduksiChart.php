<?php

namespace App\Filament\Widgets;

use App\Models\Produksi;
use Filament\Forms\Components\Select;
use Filament\Widgets\ChartWidget;

class ProduksiChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Produksi';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public ?string $filter = null;

    protected function getFilters(): ?array
    {
        $currentYear = now()->year;

        return collect(range($currentYear, $currentYear - 5))
            ->mapWithKeys(fn($year) => [
                $year => (string) $year,
            ])
            ->toArray();
    }

    protected function getData(): array
    {
        $year = $this->filter ?? now()->year;

        $data = collect(range(1, 12))->map(function ($month) use ($year) {
            return Produksi::query()
                ->whereYear('tanggal_produksi', $year)
                ->whereMonth('tanggal_produksi', $month)
                ->sum('jumlah_produksi');
        });

        return [
            'datasets' => [
                [
                    'label' => "Produksi Tahun {$year}",
                    'data' => $data->toArray(),
                ],
            ],
            'labels' => [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Agu',
                'Sep',
                'Okt',
                'Nov',
                'Des',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
