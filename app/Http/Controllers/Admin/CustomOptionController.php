<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOption;
use Illuminate\Http\Request;

class CustomOptionController extends Controller
{
    public const GROUPS = [
        'flower_type' => 'Jenis Buket / Bunga',
        'flower'      => 'Pilihan Bunga',
        'color'       => 'Warna Bunga',
        'satin_color' => 'Warna Pita Satin',
        'size'        => 'Ukuran Buket',
        'paper'       => 'Jenis Kertas Wrapping',
        'ribbon'      => 'Pita / Aksesoris',
        'extra'       => 'Tambahan (Extra)',
    ];

    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q'));
        $group = $request->query('group');

        $options = CustomOption::when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->when($group, fn ($query) => $query->where('group', $group))
            ->orderBy('group')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $groups = self::GROUPS;

        return view('admin.custom-options.index', compact('options', 'groups'));
    }

    public function create()
    {
        $groups = self::GROUPS;
        return view('admin.custom-options.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group'       => ['required', 'string', 'max:30'],
            'name'        => ['required', 'string', 'max:100'],
            'extra_price' => ['required', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        CustomOption::create([
            'group'       => $data['group'],
            'name'        => $data['name'],
            'extra_price' => $data['extra_price'],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.custom-options.index')->with('success', 'Opsi custom berhasil ditambahkan.');
    }

    public function edit(CustomOption $customOption)
    {
        $groups = self::GROUPS;
        return view('admin.custom-options.edit', compact('customOption', 'groups'));
    }

    public function update(Request $request, CustomOption $customOption)
    {
        $data = $request->validate([
            'group'       => ['required', 'string', 'max:30'],
            'name'        => ['required', 'string', 'max:100'],
            'extra_price' => ['required', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $customOption->update([
            'group'       => $data['group'],
            'name'        => $data['name'],
            'extra_price' => $data['extra_price'],
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.custom-options.index')->with('success', 'Opsi custom berhasil diperbarui.');
    }

    public function destroy(CustomOption $customOption)
    {
        $customOption->delete();
        return redirect()->route('admin.custom-options.index')->with('success', 'Opsi custom berhasil dihapus.');
    }
}