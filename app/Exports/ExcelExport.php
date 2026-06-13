<?php
namespace App\Exports;

use Shuchkin\SimpleXLSXGen;

class ExcelExport
{
    public static function produksi($query, string $filename = 'produksi.xlsx')
    {
        $data = [
            ['Kode Barang', 'Barang Produksi', 'Tanggal Produksi', 'Produksi', 'Reject', 'Shift', 'Operator', 'Keterangan', 'Dibuat']
        ];

        foreach ($query->with(['barang', 'user'])->get() as $row) {
            $data[] = [
                $row->barang?->kode_barang,
                $row->barang?->nama_barang,
                $row->tanggal_produksi?->format('d M Y'),
                $row->jumlah_produksi,
                $row->jumlah_reject,
                ucfirst($row->shift),
                $row->user?->name,
                $row->keterangan,
                $row->created_at?->format('d M Y H:i'),
            ];
        }

        SimpleXLSXGen::fromArray($data)->downloadAs($filename);
    }

    public static function barangMasuk($query, string $filename = 'barang-masuk.xlsx')
    {
        $data = [
            ['Kode Barang', 'Nama Barang', 'Jumlah Masuk', 'Tanggal Masuk', 'Petugas', 'Keterangan', 'Dibuat']
        ];

        foreach ($query->with(['barang', 'user'])->get() as $row) {
            $data[] = [
                $row->barang?->kode_barang,
                $row->barang?->nama_barang,
                $row->jumlah_masuk,
                $row->tanggal_masuk?->format('d M Y'),
                $row->user?->name,
                $row->keterangan,
                $row->created_at?->format('d M Y H:i'),
            ];
        }

        SimpleXLSXGen::fromArray($data)->downloadAs($filename);
    }

    public static function barangKeluar($query, string $filename = 'barang-keluar.xlsx')
    {
        $data = [
            ['Kode Barang', 'Nama Barang', 'Jumlah Keluar', 'Tujuan', 'Tanggal Keluar', 'Petugas', 'Keterangan', 'Dibuat']
        ];

        foreach ($query->with(['barang', 'user'])->get() as $row) {
            $data[] = [
                $row->barang?->kode_barang,
                $row->barang?->nama_barang,
                $row->jumlah_keluar,
                $row->tujuan,
                $row->tanggal_keluar?->format('d M Y'),
                $row->user?->name,
                $row->keterangan,
                $row->created_at?->format('d M Y H:i'),
            ];
        }

        SimpleXLSXGen::fromArray($data)->downloadAs($filename);
    }
}
