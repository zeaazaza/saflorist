<?php

namespace App\Exports;

use App\Models\StockMovement;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockMovementsExport implements FromCollection, WithHeadings, WithMapping
{
    // 1. Data: mutasi terbaru di atas, relasi dimuat sekalian (with)
    public function collection(): Collection
    {
        return StockMovement::with(['material', 'user'])
            ->latest()
            ->get();
    }

    // 2. Judul kolom
    public function headings(): array
    {
        return ['No', 'Tanggal', 'Bahan', 'Tipe', 'Jumlah', 'Catatan', 'Dicatat Oleh'];
    }

    // 3. Isi tiap baris
    public function map($movement): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $movement->created_at->format('d-m-Y H:i'),
            $movement->material?->name ?? '-',
            ucfirst($movement->type),
            $movement->qty,
            $movement->note ?? '-',
            $movement->user?->name ?? '-',
        ];
    }
}