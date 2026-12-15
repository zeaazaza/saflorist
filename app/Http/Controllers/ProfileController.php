<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user  = auth()->user();
        $order = Order::where('user_id', $user->id)->latest()->first(); // null kalau belum pernah pesan

        return view('profile.show', compact('user', 'order'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        auth()->user()->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}