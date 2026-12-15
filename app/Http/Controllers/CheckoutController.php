<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class CheckoutController extends Controller
{
    private function ensureOwner(Order $order): void
    {
        abort_if((int) $order->user_id !== (int) Auth::id(), 403, 'Anda tidak memiliki akses ke pesanan ini.');
    }

    public function show(Order $order)
    {
        $this->ensureOwner($order);

        $packageId = DB::table('order_items')
            ->where('order_id', $order->id)
            ->whereNotNull('package_id')
            ->value('package_id');

        return view('checkout.show', compact('order', 'packageId'));
    }

    public function store(Request $request, Order $order)
    {
        $this->ensureOwner($order);

        $data = $request->validate([
            'fulfillment'    => 'required|in:ambil,antar',
            'schedule_at'    => 'required|date|after:now',
            'address'        => 'required_if:fulfillment,antar|nullable|string|max:500',
            'payment_method' => 'required|in:mandiri,qris',
            'notes'          => 'nullable|string|max:500',
        ]);

        if ($data['fulfillment'] === 'ambil') {
            $data['address'] = null;
        }

        $order->update($data);

        if ($order->price_confirmed && (int) $order->total > 0 && Route::has('payment.show')) {
            return redirect()->route('payment.show', $order);
        }

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        $this->ensureOwner($order);

        return view('checkout.success', compact('order'));
    }
}