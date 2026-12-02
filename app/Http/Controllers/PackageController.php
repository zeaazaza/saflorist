<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->get();
        return view('packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        return view('packages.show', compact('package'));
    }

    public function buy(Request $request, Package $package)
    {
        $qty = max(1, (int) $request->input('qty', 1));
        $total = $package->price * $qty;

        $order = DB::transaction(function () use ($package, $qty, $total) {
            $order = Order::create([
                'code'            => 'SF-' . strtoupper(Str::random(8)),
                'user_id'         => Auth::id(),
                'order_type'      => 'package',
                'price_confirmed' => true,
                'total'           => $total,
            ]);

            DB::table('order_items')->insert([
                'order_id'   => $order->id,
                'package_id' => $package->id,
                'name'       => $package->name,
                'price'      => $package->price,
                'qty'        => $qty,
                'subtotal'   => $total,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $order;
        });

        return redirect()->route('checkout.show', $order);
    }
}