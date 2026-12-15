<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $packages = Package::when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%")
                ->orWhere('flower_type', 'like', "%{$q}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'integer', 'min:0'],
            'flower_type' => ['required', 'string', 'max:100'],
            'paper'       => ['nullable', 'string', 'max:100'],
            'paper_color' => ['nullable', 'string', 'max:100'],
            'size'        => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/paket'), $filename);
            $imagePath = 'images/paket/' . $filename;
        }

        Package::create([
            'name'        => $data['name'],
            'price'       => $data['price'],
            'flower_type' => $data['flower_type'],
            'paper'       => $data['paper'] ?? null,
            'paper_color' => $data['paper_color'] ?? null,
            'size'        => $data['size'] ?? null,
            'description' => $data['description'] ?? null,
            'image'       => $imagePath,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket contoh berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'integer', 'min:0'],
            'flower_type' => ['required', 'string', 'max:100'],
            'paper'       => ['nullable', 'string', 'max:100'],
            'paper_color' => ['nullable', 'string', 'max:100'],
            'size'        => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $imagePath = $package->image;
        if ($request->hasFile('image')) {
            if ($package->image && File::exists(public_path($package->image))) {
                File::delete(public_path($package->image));
            }
            $file     = $request->file('image');
            $filename = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/paket'), $filename);
            $imagePath = 'images/paket/' . $filename;
        }

        $package->update([
            'name'        => $data['name'],
            'price'       => $data['price'],
            'flower_type' => $data['flower_type'],
            'paper'       => $data['paper'] ?? null,
            'paper_color' => $data['paper_color'] ?? null,
            'size'        => $data['size'] ?? null,
            'description' => $data['description'] ?? null,
            'image'       => $imagePath,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket contoh berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->image && File::exists(public_path($package->image))) {
            File::delete(public_path($package->image));
        }
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paket contoh berhasil dihapus.');
    }
}