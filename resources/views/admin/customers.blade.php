@extends('layouts.admin')
@section('title', 'Data Pelanggan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-2 mb-4">
    <h1 class="h4 mb-0">Data Pelanggan</h1>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <div style="flex: 1; min-width: 220px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, email, atau nomor HP">
    </div>
    <button class="btn btn-secondary">Cari</button>
    @if (request('q'))
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>No. WhatsApp</th>
                    <th class="text-center">Total Pesanan</th>
                    <th class="text-end">Total Belanja</th>
                    <th>Bergabung</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($customers as $cust)
                <tr>
                    <td class="fw-bold">{{ $cust->name }}</td>
                    <td>{{ $cust->email }}</td>
                    <td>{{ $cust->phone ?? '-' }}</td>
                    <td class="text-center">{{ $cust->orders_count }}</td>
                    <td class="text-end">Rp {{ number_format((int) $cust->total_spent, 0, ',', '.') }}</td>
                    <td class="text-muted">{{ $cust->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection