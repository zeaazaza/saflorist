@extends('layouts.admin')
@section('title', 'Opsi Custom')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Opsi Buket Custom</h1>
    <a href="{{ route('admin.custom-options.create') }}" class="btn btn-primary">Tambah Opsi</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <div style="flex: 1; min-width: 200px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama opsi">
    </div>
    <div style="min-width: 200px;">
        <select name="group" class="form-select">
            <option value="">Semua Grup</option>
            @foreach ($groups as $key => $label)
                <option value="{{ $key }}" @selected(request('group') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-secondary">Filter</button>
    @if (request()->hasAny(['q', 'group']))
        <a href="{{ route('admin.custom-options.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Grup</th>
                    <th>Nama Opsi</th>
                    <th class="text-end">Biaya Tambahan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($options as $opt)
                <tr>
                    <td>{{ $groups[$opt->group] ?? $opt->group }}</td>
                    <td class="fw-bold">{{ $opt->name }}</td>
                    <td class="text-end">Rp {{ number_format($opt->extra_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $opt->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $opt->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.custom-options.edit', $opt) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.custom-options.destroy', $opt) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus opsi {{ $opt->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada opsi custom.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $options->links() }}</div>
@endsection