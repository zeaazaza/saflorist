<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = CustomOrder::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}