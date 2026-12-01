<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Order $order)
    {
        return view('checkout.show', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'fulfillment' => 'required|in:ambil,antar',
            'schedule_at' => 'required|date|after:now',
            'address'     => 'required_if:fulfillment,antar|nullable|string|max:500',
            'notes'       => 'nullable|string|max:500',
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