<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMaterials = Material::count();
        $emptyCount     = Material::where('stock', '<=', 0)->count();
        $lowCount       = Material::low()->count() - $emptyCount;

        $needRestock = Material::low()->orderBy('stock')->take(8)->get();
        $recent      = StockMovement::with(['material', 'user'])->latest()->take(5)->get();

        // data grafik: 7 hari terakhir
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());

        $rows = StockMovement::selectRaw('DATE(created_at) as d, type, SUM(qty) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('d', 'type')
            ->get();

        $labels = $days->map(fn ($d) => $d->format('d M'))->all();
        $masuk  = $days->map(fn ($d) => (int) $rows->where('d', $d->toDateString())->where('type', 'masuk')->sum('total'))->all();
        $keluar  = $days->map(fn ($d) => (int) $rows->where('d', $d->toDateString())->where('type', 'keluar')->sum('total'))->all();
        $dibuang = $days->map(fn ($d) => (int) $rows->where('d', $d->toDateString())->where('type', 'dibuang')->sum('total'))->all();
        return view('admin.dashboard', compact(
            'totalMaterials', 'lowCount', 'emptyCount', 'needRestock', 'recent',
            'labels', 'masuk', 'keluar', 'dibuang'
        ));
    }
}