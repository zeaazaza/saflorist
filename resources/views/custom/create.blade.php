@extends('layouts.saflorist')

@section('title', 'Permintaan Custom')
@section('heading', 'Pesan Buket Custom')

@section('content')
@php
    $steps = [
        ['judul' => 'Pilih bunga', 'fields' => [
            'flower_type' => ['label' => 'Tipe Bunga',  'group' => 'flower_type'],
            'flower'      => ['label' => 'Jenis Bunga', 'group' => 'flower'],
            'color'       => ['label' => 'Warna Bunga', 'group' => 'color'],
        ]],
        ['judul' => 'Ukuran dan kemasan', 'fields' => [
            'size'   => ['label' => 'Ukuran', 'group' => 'size'],
            'paper'  => ['label' => 'Kertas', 'group' => 'paper'],
            'ribbon' => ['label' => 'Pita',   'group' => 'ribbon'],
        ]],
    ];

    $satinColors = ['Merah', 'Hitam', 'Pink', 'Putih', 'Biru Tua', 'Cokelat'];
@endphp

<style>
/* LATAR FOTO (sama dengan halaman lain) */
body::before {
    content: "";
    position: fixed; inset: 0; z-index: -2;
    background: url('{{ asset('images/bg-saflorist.jpg') }}') center / cover no-repeat;
    filter: blur(2px) saturate(1.05);
    transform: scale(1.05);
}
body::after {
    content: "";
    position: fixed; inset: 0; z-index: -1;
    background: linear-gradient(rgba(253, 241, 243, .28), rgba(251, 227, 232, .18));
}

.form-glass, .ringkasan-card {
    background: rgba(255, 255, 255, .86);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, .85);
    border-radius: 20px;
    box-shadow: 0 18px 40px rgba(196, 86, 110, .16);
    animation: naik .6s ease both;
}
@keyframes naik { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

.langkah-judul { display: flex; align-items: center; gap: .6rem; margin: 1.4rem 0 .9rem; }
.langkah-judul:first-of-type { margin-top: 0; }
.langkah-judul h5 { margin: 0; font-family: 'Playfair Display', serif; color: var(--green-dark); font-size: 1.15rem; }
.langkah-no {
    width: 30px; height: 30px; border-radius: 50%; background: var(--rose-dark); color: #fff;
    display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem;
}

/* PILIHAN BERBENTUK KAPSUL */
.chip-group { display: flex; flex-wrap: wrap; gap: .5rem; }
.chip-opt {
    padding: .4rem 1rem; border: 1px solid #e8b9c4; border-radius: 999px;
    background: #fff; color: #5a5054; cursor: pointer; font-size: .9rem;
    transition: background .2s, color .2s, border-color .2s, transform .15s;
}
.chip-opt:hover { border-color: var(--rose-dark); transform: translateY(-1px); }
.chip-opt small { opacity: .75; margin-left: .25rem; }
.btn-check:checked + .chip-opt { background: var(--rose-dark); border-color: var(--rose-dark); color: #fff; }
.btn-check:focus-visible + .chip-opt { outline: 3px solid rgba(201, 102, 122, .4); outline-offset: 2px; }

.btn-check:disabled + .chip-opt {
    opacity: .42;
    cursor: not-allowed;
    background: #f5f2f3;
    border-color: #e3d8dc;
    color: #9a8f93;
    transform: none;
}

/* RINGKASAN */
.ringkasan-card { position: sticky; top: 92px; padding: 1.25rem; }
.ringkasan-card h5 { font-family: 'Playfair Display', serif; color: var(--green-dark); }
.ringkasan-list { list-style: none; padding: 0; margin: 0 0 1rem; font-size: .9rem; }
.ringkasan-list li { display: flex; justify-content: space-between; gap: 1rem; padding: .4rem 0; border-bottom: 1px dashed #efd3da; }
.ringkasan-list li span:first-child { color: var(--muted); }
.ringkasan-list li span:last-child { font-weight: 700; text-align: right; }
.estimasi { background: #fde4ea; border-radius: 14px; padding: .8rem 1rem; }
.estimasi strong { color: #b0405b; font-size: 1.2rem; }

.btn-reset-custom {
    border: 1px solid #d99aa8;
    background: #fff;
    color: var(--rose-dark);
    border-radius: 10px;
    font-weight: 600;
    transition: background .2s, color .2s, border-color .2s;
}
.btn-reset-custom:hover {
    background: #fde4ea;
    border-color: var(--rose-dark);
    color: #9e3851;
}
</style>

<div class="row g-3 justify-content-center">
    {{-- FORM --}}
    <div class="col-lg-8">
        <div class="form-glass p-3 p-md-4">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">Mohon periksa kembali isian kamu.</div>
            @endif

            <form id="form-custom" action="{{ route('custom.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @foreach ($steps as $i => $step)
                    <div class="langkah-judul">
                        <span class="langkah-no">{{ $i + 1 }}</span>
                        <h5>{{ $step['judul'] }}</h5>
                    </div>

                    @foreach ($step['fields'] as $field => $info)
                        <div class="mb-3">
                            <label class="form-label">{{ $info['label'] }}</label>
                            <div class="chip-group">
                                @forelse ($options[$info['group']] ?? [] as $opt)
                                    <input type="radio" class="btn-check" name="{{ $field }}"
                                           id="{{ $field }}-{{ $opt->id }}" value="{{ $opt->name }}"
                                           data-price="{{ $opt->extra_price }}" @checked(old($field) == $opt->name)>
                                    <label class="chip-opt" for="{{ $field }}-{{ $opt->id }}">
                                        {{ $opt->name }}
                                        @if ($opt->extra_price > 0)
                                            <small>+Rp{{ number_format($opt->extra_price, 0, ',', '.') }}</small>
                                        @endif
                                    </label>
                                @empty
                                    <span class="meta">Pilihan belum tersedia.</span>
                                @endforelse
                            </div>
                            @error($field) <small class="text-danger">{{ $info['label'] }} wajib diisi.</small> @enderror
                        </div>

                        @if ($field === 'color')
                            <div class="mb-3 d-none" id="satin-color-wrapper">
                                <label class="form-label">Warna Lilitan Pita</label>
                                <div class="chip-group">
                                    @foreach ($satinColors as $idx => $satinColor)
                                        <input type="radio" class="btn-check satin-color-input"
                                               name="satin_color" id="satin-color-{{ $idx }}"
                                               value="{{ $satinColor }}" data-price="0"
                                               @checked(old('satin_color') == $satinColor) disabled>
                                        <label class="chip-opt" for="satin-color-{{ $idx }}">
                                            {{ $satinColor }}
                                        </label>
                                    @endforeach
                                </div>
                                @error('satin_color') <small class="text-danger">Warna Lilitan Pita wajib diisi.</small> @enderror
                            </div>
                        @endif
                    @endforeach
                @endforeach

                <div class="langkah-judul">
                    <span class="langkah-no">3</span>
                    <h5>Tambahan dan ucapan</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tambahan</label>
                    <div class="chip-group">
                        @forelse ($options['extra'] ?? [] as $opt)
                            <input type="checkbox" class="btn-check extra-check" name="extras[]"
                                   id="extra{{ $opt->id }}" value="{{ $opt->name }}"
                                   data-price="{{ $opt->extra_price }}"
                                   @checked(in_array($opt->name, old('extras', [])))>
                            <label class="chip-opt" for="extra{{ $opt->id }}">
                                {{ $opt->name }}
                                @if ($opt->extra_price > 0)
                                    <small>+Rp{{ number_format($opt->extra_price, 0, ',', '.') }}</small>
                                @endif
                            </label>
                        @empty
                            <span class="meta">Pilihan belum tersedia.</span>
                        @endforelse
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kartu Ucapan</label>
                    <textarea name="greeting_card" class="form-control" rows="3"
                              placeholder="Tulis pesan untuk penerima (opsional)">{{ old('greeting_card') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Referensi</label>
                    <input type="file" name="reference_image" id="reference_image" class="form-control" accept="image/*">
                    <img id="preview" class="img-fluid rounded mt-2 d-none" style="max-height:200px" alt="Pratinjau gambar">
                    @error('reference_image') <small class="text-danger">Gambar harus berupa file gambar, maksimal 2 MB.</small> @enderror
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-rose px-4 py-2">Kirim Permintaan</button>
                    <button type="button" id="btn-reset-form" class="btn btn-reset-custom px-4 py-2">Bersihkan Pilihan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="col-lg-4">
        <div class="ringkasan-card">
            <h5 class="mb-3">Ringkasan Pilihanmu</h5>
            <ul class="ringkasan-list" id="ringkasan"></ul>
            <div class="estimasi">
                <div class="small meta">Estimasi biaya tambahan</div>
                <strong id="estimate">Rp0</strong>
            </div>
            <div class="small meta mt-2">Harga dasar dan harga akhir ditetapkan oleh admin.</div>
        </div>
    </div>
</div>

<script>
    const fmt = n => 'Rp' + n.toLocaleString('id-ID');
    const SATIN_TYPE = 'Bunga Lilitan Pita Satin';
    const SATIN_FLOWER = 'Mawar';

    const labels = {
        flower_type: 'Tipe bunga',
        flower: 'Jenis bunga',
        color: 'Warna bunga',
        satin_color: 'Warna lilitan pita',
        size: 'Ukuran',
        paper: 'Kertas',
        ribbon: 'Pita',
    };

    function sinkronkanLogikaSatin() {
        const selectedType = document.querySelector('input[name="flower_type"]:checked')?.value || '';
        const isSatin = selectedType === SATIN_TYPE;

        // 1. Jenis Bunga: hanya Mawar yang aktif jika Satin
        const flowerInputs = [...document.querySelectorAll('input[name="flower"]')];
        const mawarInput = flowerInputs.find(el => el.value === SATIN_FLOWER);

        flowerInputs.forEach(input => {
            if (isSatin) {
                const bolehAktif = input.value === SATIN_FLOWER;
                input.disabled = !bolehAktif;
                if (!bolehAktif && input.checked) {
                    input.checked = false;
                }
            } else {
                input.disabled = false;
            }
        });

        if (isSatin && mawarInput && !mawarInput.checked) {
            mawarInput.checked = true;
        }

        // 2. Warna Bunga: nonaktif & reset jika Satin
        const colorInputs = [...document.querySelectorAll('input[name="color"]')];
        colorInputs.forEach(input => {
            if (isSatin) {
                input.checked = false;
                input.disabled = true;
            } else {
                input.disabled = false;
            }
        });

        // 3. Warna Lilitan Pita: muncul & aktif hanya jika Satin
        const satinWrapper = document.getElementById('satin-color-wrapper');
        const satinInputs = [...document.querySelectorAll('.satin-color-input')];

        if (isSatin) {
            satinWrapper.classList.remove('d-none');
            satinInputs.forEach(input => {
                input.disabled = false;
            });
        } else {
            satinWrapper.classList.add('d-none');
            satinInputs.forEach(input => {
                input.checked = false;
                input.disabled = true;
            });
        }
    }

    function tambahBaris(list, label, nilai) {
        const li = document.createElement('li');
        const a = document.createElement('span');
        const b = document.createElement('span');
        a.textContent = label;
        b.textContent = nilai;
        li.append(a, b);
        list.appendChild(li);
    }

    function hitung() {
        let total = 0;
        const list = document.getElementById('ringkasan');
        list.innerHTML = '';

        const selectedType = document.querySelector('input[name="flower_type"]:checked')?.value || '';
        const isSatin = selectedType === SATIN_TYPE;

        Object.entries(labels).forEach(([name, label]) => {
            if (name === 'satin_color' && !isSatin) return;
            if (name === 'color' && isSatin) return;

            const dipilih = document.querySelector(`input[name="${name}"]:checked:not(:disabled)`);
            total += parseInt(dipilih?.dataset.price || 0);
            tambahBaris(list, label, dipilih ? dipilih.value : '-');
        });

        const extras = [...document.querySelectorAll('.extra-check:checked')];
        extras.forEach(c => total += parseInt(c.dataset.price || 0));
        tambahBaris(list, 'Tambahan', extras.length ? extras.map(c => c.value).join(', ') : '-');

        document.getElementById('estimate').textContent = fmt(total);
    }

    document.getElementById('form-custom').addEventListener('change', () => {
        sinkronkanLogikaSatin();
        hitung();
    });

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

    document.getElementById('btn-reset-form').addEventListener('click', () => {
        const form = document.getElementById('form-custom');

        form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
            input.checked = false;
        });

        form.querySelector('textarea[name="greeting_card"]').value = '';
        const fileInput = document.getElementById('reference_image');
        fileInput.value = '';

        const img = document.getElementById('preview');
        img.src = '';
        img.classList.add('d-none');

        sinkronkanLogikaSatin();
        hitung();
    });

    sinkronkanLogikaSatin();
    hitung();
</script>
@endsection