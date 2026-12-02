@extends('layouts.saflorist')

@section('title', 'Permintaan Custom')
@section('heading', 'Pesan Buket Custom')

@section('content')
@php
    $fields = [
        'flower_type' => ['label' => 'Jenis Bunga', 'group' => 'flower'],
        'color'       => ['label' => 'Warna',       'group' => 'color'],
        'size'        => ['label' => 'Ukuran',      'group' => 'size'],
        'paper'       => ['label' => 'Kertas',      'group' => 'paper'],
        'ribbon'      => ['label' => 'Pita',        'group' => 'ribbon'],
    ];
@endphp

<div class="card">
    <div class="card-body p-4">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">Mohon periksa kembali isian kamu.</div>
    @endif

    <form action="{{ route('custom.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @foreach ($fields as $field => $info)
            <div class="mb-3">
                <label class="form-label">{{ $info['label'] }}</label>
                <select name="{{ $field }}" class="form-select">
                    <option value="">-- Pilih {{ strtolower($info['label']) }} --</option>
                    @foreach ($options[$info['group']] ?? [] as $opt)
                        <option value="{{ $opt->name }}" data-price="{{ $opt->extra_price }}">{{ $opt->name }}
                            @if ($opt->extra_price > 0) (+Rp{{ number_format($opt->extra_price, 0, ',', '.') }}) @endif
                        </option>
                    @endforeach
                </select>
                @error($field) <small class="text-danger">{{ $info['label'] }} wajib diisi.</small> @enderror
            </div>
        @endforeach

        <div class="mb-3">
            <label class="form-label">Tambahan</label>
            @foreach ($options['extra'] ?? [] as $opt)
                <div class="form-check">
                    <input class="form-check-input extra-check" type="checkbox" name="extras[]"
                           value="{{ $opt->name }}" data-price="{{ $opt->extra_price }}" id="extra{{ $opt->id }}">
                    <label class="form-check-label" for="extra{{ $opt->id }}">{{ $opt->name }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Kartu Ucapan</label>
            <textarea name="greeting_card" class="form-control" rows="3" placeholder="Tulis pesan untuk penerima (opsional)"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Referensi</label>
            <input type="file" name="reference_image" id="reference_image" class="form-control" accept="image/*">
            <img id="preview" class="img-fluid rounded mt-2 d-none" style="max-height:200px" alt="Pratinjau gambar">
            @error('reference_image') <small class="text-danger">Gambar harus berupa file gambar, maksimal 2 MB.</small> @enderror
        </div>

        <div class="alert alert-light border">
            Estimasi biaya tambahan: <strong id="estimate">Rp0</strong>
            <div class="small meta">Harga dasar dan harga akhir ditetapkan oleh admin.</div>
        </div>

        <button class="btn btn-rose px-4 py-2">Kirim Permintaan</button>
    </form>
    </div>
</div>

<script>
    const fmt = n => 'Rp' + n.toLocaleString('id-ID');

    function hitung() {
        let total = 0;
        document.querySelectorAll('select').forEach(s => {
            const opt = s.options[s.selectedIndex];
            total += parseInt(opt?.dataset.price || 0);
        });
        document.querySelectorAll('.extra-check:checked').forEach(c => {
            total += parseInt(c.dataset.price || 0);
        });
        document.getElementById('estimate').textContent = fmt(total);
    }

    document.querySelectorAll('select').forEach(s => s.addEventListener('change', hitung));
    document.querySelectorAll('.extra-check').forEach(c => c.addEventListener('change', hitung));

    document.getElementById('reference_image').addEventListener('change', e => {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        } else {
            img.classList.add('d-none');
        }
    });

    hitung();
</script>
@endsection