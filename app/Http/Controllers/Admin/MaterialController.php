<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::query()
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->boolean('low'), fn ($q) => $q->low())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $lowCount = Material::low()->count();

        return view('admin.materials.index', compact('materials', 'lowCount'));
    }

    public function export()
    {
        $materials = Material::orderBy('name')->get();
        $filename  = 'stok-bahan-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($materials) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Nama Bahan', 'Satuan', 'Stok', 'Stok Minimum', 'Status']);

            foreach ($materials as $m) {
                $status = $m->stock <= 0 ? 'Habis' : ($m->isLow() ? 'Menipis' : 'Aman');
                fputcsv($out, [$m->name, $m->unit, $m->stock, $m->min_stock, $status]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf()
    {
        $materials = Material::orderBy('name')->get();

        return Pdf::loadView('admin.materials.pdf', compact('materials'))
            ->setPaper('a4')
            ->download('stok-bahan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function create()
    {
        return view('admin.materials.create');
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'unit'          => ['required', Rule::in(Material::UNITS)],
            'min_stock'     => 'required|integer|min:0',
            'initial_stock' => 'nullable|integer|min:0',
        ]);

        $material = Material::create([
            'name'      => $data['name'],
            'unit'      => $data['unit'],
            'min_stock' => $data['min_stock'],
        ]);

        // stok awal dicatat sebagai mutasi supaya riwayat lengkap
        if (($data['initial_stock'] ?? 0) > 0) {
            $stock->record($material->id, 'masuk', $data['initial_stock'], 'Stok awal', null, Auth::id());
        }

        return redirect()->route('admin.materials.index')->with('success', 'Bahan berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    // Stok TIDAK diubah di sini. Ubah stok lewat menu Mutasi Stok.
    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'unit'      => ['required', Rule::in(Material::UNITS)],
            'min_stock' => 'required|integer|min:0',
        ]);

        $material->update($data);

        return redirect()->route('admin.materials.index')->with('success', 'Bahan berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()->route('admin.materials.index')->with('success', 'Bahan berhasil dihapus.');
    }
}