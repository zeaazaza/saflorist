<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function catalog(Request $request)
    {
        // 1. Ambil data kategori untuk tab filter
        $categories = Category::all();

        // 2. Query Produk
        $query = Product::with('category'); // Eager loading agar tidak lambat

        // 3. Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 4. Fitur Filter Kategori (berdasarkan slug)
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // 5. Ambil produk dengan pagination
        $products = $query->latest()->paginate(8)->withQueryString();

        // 6. Kirim ke view 'catalog' (bukan 'shop.catalog')
       return view('shop.catalog', compact('products', 'categories'));
    }
}