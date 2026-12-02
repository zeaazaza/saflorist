<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use InvalidArgumentException;
use App\Exports\StockMovementsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $movements = StockMovement::with(['material', 'user'])
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->material_id, fn ($q, $id) => $q->where('material_id', $id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $materials = Material::withTrashed()->orderBy('name')->get();

        return view('admin.stock.index', compact('movements', 'materials'));
    }

    public function export()
    {
        return Excel::download(new StockMovementsExport, 'mutasi-stok-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $movements = StockMovement::with(['material', 'user'])->latest()->get();

        return Pdf::loadView('admin.stock.pdf', compact('movements'))
            ->setPaper('a4', 'landscape')
            ->download('mutasi-stok-' . now()->format('Y-m-d') . '.pdf');
    }

    public function create(Request $request)
    {
        $materials = Material::withTrashed()->orderBy('name')->get();
        $selected  = $request->material_id;
        $type      = in_array($request->type, ['masuk', 'keluar', 'dibuang']) ? 
        $request->type : 'masuk';

        return view('admin.stock.create', compact('materials', 'selected', 'type'));
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'type'        => 'required|in:masuk,keluar,dibuang',
            'qty'         => 'required|integer|min:1',
            'note'        => 'nullable|string|max:255',
        ]);

        try {
            $stock->record((int) $data['material_id'], $data['type'], (int) $data['qty'], $data['note'] ?? null, null, auth()->id());
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['qty' => $e->getMessage()]);
        }

        return redirect()->route('admin.stock.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}