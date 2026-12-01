<?php

namespace App\Http\Controllers;

use App\Models\CustomOption;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
    // tampilkan form request custom
    public function create()
    {
        // kelompokka pilihan berdasarkan type: flower, color, size, dst.
        $options = CustomOption::where('is_active', true)
            ->get()
            ->groupBy('group');

        return view('custom.create', compact('options'));
    }

    // simpan pesanan custom
    public function store(Request $request)
    {
        $data = $request->validate([
            'flower_type'     => 'required|string|max:255',
            'color'           => 'required|string|max:255',
            'size'            => 'required|string|max:255',
            'paper'           => 'nullable|string|max:255',
            'ribbon'          => 'nullable|string|max:255',
            'extras'          => 'nullable|array',
            'greeting_card'   => 'nullable|string',
            'reference_image' => 'nullable|image|max:2048',
        ]);

        // Array pilihan tambahan disimpan sebagai teks dipisah koma
        $data['extras'] = isset($data['extras']) ? implode(', ', $data['extras']) : null;

        // Simpan gambar referensi kalau ada
        if ($request->hasFile('reference_image')) {
            $data['reference_image'] = $request->file('reference_image')
                ->store('references', 'public');
        }

        // user_id diisi setelah login Anggota 1 jadi
        $data['user_id'] = auth()->id();

        $order = CustomOrder::create($data);

        return redirect()->route('orders.show', $order);
    }

    // tampilkan detail pesanan
    public function show(CustomOrder $order)
    {
        return view('orders.show', compact('order'));
    }
}