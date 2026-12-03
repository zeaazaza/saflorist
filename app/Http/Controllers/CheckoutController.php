<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show(Order $order)
    {
        $packageId = DB::table('order_items')
            ->where('order_id', $order->id)
            ->whereNotNull('package_id')
            ->value('package_id');

        return view('checkout.show', compact('order', 'packageId'));
    }

    public function store(Request $request, Order $order)
    {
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

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        return view('checkout.success', compact('order'));
    }
}