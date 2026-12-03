<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with('customRequest')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $itemNames = DB::table('order_items')
            ->whereIn('order_id', $orders->pluck('id'))
            ->pluck('name', 'order_id');

        return view('orders.index', compact('orders', 'itemNames'));
    }
}