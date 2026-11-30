<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(CustomOrder $order)
    {
        return view('checkout.show', compact('order'));
    }

    public function store(Request $request, CustomOrder $order)
    {
        $data = $request->validate([
            'delivery_method' => 'required|in:pickup,delivery',
            'schedule_at'     => 'required|date|after:now',
            'address'         => 'required_if:delivery_method,delivery|nullable|string|max:500',
            'notes'           => 'nullable|string|max:500',
        ]);

        if ($data['delivery_method'] === 'pickup') {
            $data['address'] = null;
        }

        $order->update($data);

        return redirect()->route('checkout.success', $order);
    }

    public function success(CustomOrder $order)
    {
        return view('checkout.success', compact('order'));
    }
}