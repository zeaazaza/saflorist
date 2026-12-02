<div class="mb-3">
    <label class="form-label" for="name">Nama Bahan</label>
    <input type="text" id="name" name="name" value="{{ old('name', $material->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Mawar Merah">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="unit">Satuan</label>
        @php $currentUnit = old('unit', $material->unit ?? ''); @endphp
        <select id="unit" name="unit" class="form-select @error('unit') is-invalid @enderror">
            <option value="">Pilih Satuan</option>
            @foreach (\App\Models\Material::UNITS as $u)
                <option value="{{ $u }}" @selected($currentUnit === $u)>{{ ucwords($u) }}</option>
            @endforeach
            @if ($currentUnit && ! in_array($currentUnit, \App\Models\Material::UNITS))
                <option value="{{ $currentUnit }}" selected>{{ ucwords($currentUnit) }} (Perlu Diganti)</option>
            @endif
        </select>
        @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="min_stock">Stok Minimum</label>
        <input type="number" min="0" id="min_stock" name="min_stock" value="{{ old('min_stock', $material->min_stock ?? 0) }}"
               class="form-control @error('min_stock') is-invalid @enderror">
        <div class="form-text">Di bawah angka ini, bahan ditandai menipis.</div>
        @error('min_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>