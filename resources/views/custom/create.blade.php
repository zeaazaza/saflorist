<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request Custom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h3>Request Buket Custom</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">Periksa kembali isian kamu.</div>
    @endif

    <form action="{{ route('custom.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @foreach (['flower_type' => 'flower', 'color' => 'color', 'size' => 'size', 'paper' => 'paper', 'ribbon' => 'ribbon'] as $field => $group)
            <div class="mb-3">
                <label class="form-label text-capitalize">{{ str_replace('_', ' ', $field) }}</label>
                <select name="{{ $field }}" class="form-select">
                    <option value="">-- Pilih --</option>
                    @foreach ($options[$group] ?? [] as $opt)
                        <option value="{{ $opt->name }}" data-price="{{ $opt->extra_price }}">{{ $opt->name }}
                            @if ($opt->extra_price > 0) (+Rp{{ number_format($opt->extra_price, 0, ',', '.') }}) @endif
                        </option>
                    @endforeach
                </select>
                @error($field) <small class="text-danger">{{ $message }}</small> @enderror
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
            <textarea name="greeting_card" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Referensi</label>
            <input type="file" name="reference_image" id="reference_image" class="form-control" accept="image/*">
            <img id="preview" class="img-fluid rounded mt-2 d-none" style="max-height:200px" alt="Preview">
            @error('reference_image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="alert alert-light border">
            Estimasi tambahan biaya: <strong id="estimate">Rp0</strong>
            <div class="small text-muted">Harga dasar dan harga final ditetapkan admin.</div>
        </div>

        <button class="btn btn-danger">Kirim Request</button>
    </form>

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
</body>
</html>