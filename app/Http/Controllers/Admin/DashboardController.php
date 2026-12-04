<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMaterials = Material::count();$emptyCount     = Material::where('stock', '<=', 0)->count();
        $lowCount       = Material::low()->count() -$emptyCount;

        $needRestock = Material::low()->orderBy('stock')->take(8)->get();$recent      = StockMovement::with(['material', 'user'])->latest()->take(5)->get();

        // Grafik stok 7 hari terakhir
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());

        $rows = StockMovement::selectRaw('DATE(created_at) as d, type, SUM(qty) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('d', 'type')
            ->get();

        $labels  = $days->map(fn ($d) => $d->format('d M'))->all();$masuk   = $days->map(fn ($d) => (int) $rows->where('d',$d->toDateString())->where('type', 'masuk')->sum('total'))->all();
        $keluar  =$days->map(fn ($d) => (int)$rows->where('d', $d->toDateString())->where('type', 'keluar')->sum('total'))->all();$dibuang = $days->map(fn ($d) => (int) $rows->where('d',$d->toDateString())->where('type', 'dibuang')->sum('total'))->all();

        // Metrik Penjualan & Pesanan
        $todayRevenue = (int) Order::where('status', '!=', 'dibatalkan')
            ->whereDate('created_at', today())
            ->sum('paid_amount');

        $monthRevenue = (int) Order::where('status', '!=', 'dibatalkan')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('paid_amount');

        $newOrdersCount = Order::whereIn('status', ['menunggu_konfirmasi', 'Menunggu Konfirmasi'])->count();$todaySchedules = Order::with('user')
            ->whereDate('schedule_at', today())
            ->where('status', '!=', 'dibatalkan')
            ->orderBy('schedule_at')
            ->get();

        $rawStatus = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $statusSummary = [];
        foreach (OrderService::STATUS as $key => [$label, $icon,$tone]) {
            $count =$rawStatus->filter(fn ($r) => OrderService::normalizeStatus($r->status) === $key)->sum('total');$statusSummary[$key] = ['label' =>$label, 'count' => (int) $count, 'tone' =>$tone];
        }

        $topProducts = OrderItem::select('name', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('order', fn ($q) =>$q->where('status', '!=', 'dibatalkan'))
            ->groupBy('name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMaterials', 'lowCount', 'emptyCount', 'needRestock', 'recent',
            'labels', 'masuk', 'keluar', 'dibuang',
            'todayRevenue', 'monthRevenue', 'newOrdersCount', 'todaySchedules',
            'statusSummary', 'topProducts'
        ));
    }

    public function customers(Request $request)
    {
        $q = trim((string)$request->query('q'));

        $customers = User::where('role', '!=', 'admin')
            ->when($q !== '', fn ($query) =>$query->where(fn ($w) =>$w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($query) =>$query->where('status', '!=', 'dibatalkan')], 'paid_amount')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers', compact('customers'));
    }

    private function salesBaseQuery(Request $request)
    {
        return Order::with('user')
            ->where('status', '!=', 'dibatalkan')
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=',$request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=',$request->to));
    }

    public function reports(Request $request)
    {
        $orders = $this->salesBaseQuery($request)->latest()->paginate(15)->withQueryString();

        $summaryQuery =$this->salesBaseQuery($request);$totalOrders  = (clone $summaryQuery)->count();$totalOmzet   = (int) (clone $summaryQuery)->sum('total');$totalMasuk   = (int) (clone $summaryQuery)->sum('paid_amount');$totalPiutang = max(0, $totalOmzet -$totalMasuk);

        return view('admin.reports', compact('orders', 'totalOrders', 'totalOmzet', 'totalMasuk', 'totalPiutang'));
    }

public function exportSalesExcel(Request $request)
    {
        $orders   = $this->salesBaseQuery($request)->latest()->get();
        $filename = 'laporan-penjualan-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'Tipe', 'Status', 'Total', 'Sudah Dibayar', 'Sisa']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->code,
                    $order->created_at?->format('Y-m-d H:i'),
                    $order->user->name ?? '-',
                    strtoupper((string) $order->order_type),
                    OrderService::meta($order->status)[0],
                    (int) $order->total,
                    (int) $order->paid_amount,
                    max(0, (int) $order->total - (int) $order->paid_amount),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportSalesPdf(Request $request)
    {
        $orders     = $this->salesBaseQuery($request)->latest()->get();
        $totalOmzet = (int)$orders->sum('total');
        $totalMasuk = (int)$orders->sum('paid_amount');
        $from       =$request->query('from');
        $to         =$request->query('to');

        return Pdf::loadView('admin.reports-pdf', compact('orders', 'totalOmzet', 'totalMasuk', 'from', 'to'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-penjualan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function settings()
    {
        $settings = DB::table('settings')->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data =$request->validate([
            'wa_number'     => ['required', 'string', 'max:25'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'open_hours'    => ['nullable', 'string', 'max:100'],
        ]);

        foreach ($data as $key =>$value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}