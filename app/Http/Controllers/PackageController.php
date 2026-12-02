<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
public function index(\Illuminate\Http\Request $request)
{
    $q    = trim((string) $request->query('q'));
    $type = $request->query('jenis');
    $sort = $request->query('urut');

    $packages = Package::where('is_active', true)
        ->when($q !== '', fn ($query) => $query->where(
            fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")
        ))
        ->when($type, fn ($query) => $query->where('flower_type', $type))
        ->when($sort === 'termurah', fn ($query) => $query->orderBy('price'))
        ->when($sort === 'termahal', fn ($query) => $query->orderByDesc('price'))
        ->when(! in_array($sort, ['termurah', 'termahal'], true), fn ($query) => $query->latest())
        ->get();

    $types = Package::where('is_active', true)->distinct()->orderBy('flower_type')->pluck('flower_type');

    return view('packages.index', compact('packages', 'types', 'q', 'type', 'sort'));
}

    public function show(Package $package)
    {
        return view('packages.show', compact('package'));
    }
}