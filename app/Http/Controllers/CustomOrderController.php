<?php

namespace App\Http\Controllers;

use App\Models\CustomOption;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomOrderController extends Controller
{
    public function create()
    {
        $options = CustomOption::where('is_active', true)
            ->get()
            ->groupBy('type');

        return view('custom.create', compact('options'));
    }

    public function store(Request $request)
    {
        $isSatin = $request->input('flower_type') === 'Bunga Lilitan Pita Satin';

        $data = $request->validate([
            'flower_type'     => 'required|string|max:255',
            'flower'          => 'nullable|string|max:255',
            'color'           => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(! $isSatin),
            ],
            'satin_color'     => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($isSatin),
            ],
            'size'            => 'required|string|max:255',
            'paper'           => 'nullable|string|max:255',
            'ribbon'          => 'nullable|string|max:255',
            'extras'          => 'nullable|array',
            'greeting_card'   => 'nullable|string|max:500',
            'reference_image' => 'nullable|image|max:2048',
        ]);

        if ($isSatin) {
            $data['flower'] = 'Mawar';
            $data['color'] = null;
        } else {
            $data['satin_color'] = null;
        }

        $image = $request->hasFile('reference_image')
            ? $request->file('reference_image')->store('references', 'public')
            : null;

        $order = DB::transaction(function () use ($data, $image) {
            $order = Order::create([
                'code'            => 'SF-' . strtoupper(Str::random(8)),
                'user_id'         => auth()->id(),
                'order_type'      => 'custom',
                'price_confirmed' => false,
                'card_message'    => $data['greeting_card'] ?? null,
            ]);

            $order->customRequest()->create([
                'flower_type'     => $data['flower_type'],
                'flower'          => $data['flower'] ?? null,
                'color'           => $data['color'] ?? null,
                'satin_color'     => $data['satin_color'] ?? null,
                'size'            => $data['size'],
                'paper'           => $data['paper'] ?? null,
                'ribbon'          => $data['ribbon'] ?? null,
                'extras'          => $data['extras'] ?? [],
                'reference_image' => $image,
            ]);

            return $order;
        });

        return redirect()->route('checkout.show', $order);
    }

    public function show(Order $order)
    {
        $order->load('customRequest');
        $items = DB::table('order_items')->where('order_id', $order->id)->get();

        return view('orders.show', compact('order', 'items'));
    }
}