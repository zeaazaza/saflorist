<?php

namespace App\Exports;

use App\Models\Material;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaterialsExport implements FromCollection, WithHeadings, WithMapping
{
    // 1. Data apa yang diekspor
    public function collection(): Collection
    {
        return Material::orderBy('name')->get();
    }

    // 2. Judul kolom di baris pertama Excel
    public function headings(): array
    {
        return ['No', 'Nama Bahan', 'Satuan', 'Stok', 'Stok Minimum', 'Status'];
    }

    // 3. Isi tiap baris: kolom mana diambil dan dalam urutan apa
    public function map($material): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $material->name,
            $material->unit,
            $material->stock,
            $material->min_stock,
            $material->isLow() ? 'Menipis' : 'Aman',
        ];
    }
}