<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q'));
        $type = $request->query('jenis');
        $sort = $request->query('urut');

        $packages = Package::where('is_active', true)
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")
            ))
            ->when($type, fn ($query) => $query->where('flower_type', $type))
            ->when($sort === 'termurah', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'termahal', fn ($query) => $query->orderByDesc('price'))
            ->when(! in_array($sort, ['termurah', 'termahal'], true), fn ($query) => $query->latest())
            ->get();

        $types = Package::where('is_active', true)->distinct()->orderBy('flower_type')->pluck('flower_type');

        return view('packages.index', compact('packages', 'types', 'q', 'type', 'sort'));
    }

    public function show(Package $package)
    {
        return view('packages.show', compact('package'));
    }

    public function buy(Request $request, Package $package)
    {
        $qty   = max(1, min(99, (int) $request->input('qty', 1)));
        $price = (int) ($package->price ?? 0);
        $total = $price * $qty;

        $sizeLower  = strtolower(trim((string) ($package->size ?? '')));
        $dpRequired = in_array($sizeLower, ['medium', 'large', 'sedang', 'besar'], true);

        $order = DB::transaction(function () use ($package, $qty, $price, $total, $dpRequired) {
            $order = Order::create([
                'code'            => OrderService::makeCode(),
                'user_id'         => Auth::id(),
                'order_type'      => 'package',
                'status'          => 'menunggu_konfirmasi',
                'price_confirmed' => $price > 0,
                'dp_required'     => $dpRequired,
                'subtotal'        => $total,
                'total'           => $total,
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'package_id' => $package->id,
                'name'       => $package->name,
                'price'      => $price,
                'qty'        => $qty,
                'subtotal'   => $total,
            ]);

            return $order;
        });

        return redirect()->route('checkout.show', $order);
    }
}