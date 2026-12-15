<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Pesan produk dari katalog (/catalog):
 *   create -> halaman ringkasan + isi jumlah
 *   store  -> buat pesanan lalu arahkan ke halaman checkout/pembayaran
 */
class ProductOrderController extends Controller
{
    public function create(Product $product)
    {
        return view('shop.pesan', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $qty      = (int) $data['qty'];
        $rawPrice = $product->price_start ?? $product->price;
        $hasPrice = ! is_null($rawPrice) && (int) $rawPrice > 0;
        $price    = $hasPrice ? (int) $rawPrice : 0;
        $total    = $price * $qty;

        $order = DB::transaction(function () use ($product, $qty, $hasPrice, $price, $total) {
            $order = Order::create([
                'code'            => OrderService::makeCode(),
                'user_id'         => Auth::id(),
                'order_type'      => 'product',
                'status'          => 'menunggu_konfirmasi',
                'price_confirmed' => $hasPrice,
                'subtotal'        => $total,
                'total'           => $total,
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $price,
                'qty'        => $qty,
                'subtotal'   => $total,
            ]);

            return $order;
        });

        return redirect()->route('checkout.show', $order);
    }
}