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

/* ===== FORM PENGISIAN: kaca lembut, kapsul ramping ===== */
.form-glass {
    background: rgba(255, 255, 255, .66);
    -webkit-backdrop-filter: blur(14px) saturate(140%); backdrop-filter: blur(14px) saturate(140%);
    border: 1px solid rgba(255, 255, 255, .8);
    border-radius: 26px;
    box-shadow: 0 14px 36px rgba(0, 0, 0, .10);
}
.form-glass .langkah-judul { margin: 1.6rem 0 .8rem; }
.form-glass .langkah-judul:first-of-type { margin-top: .2rem; }
.form-glass .langkah-judul h5 { font-size: 1.1rem; font-weight: 700; color: #4a3b2f; }
.form-glass .langkah-no { width: 28px; height: 28px; font-size: .82rem; background: linear-gradient(135deg, #c95f7e, #b04a68); box-shadow: 0 3px 8px rgba(176, 74, 104, .3); }
.form-glass .form-label { font-size: .86rem; font-weight: 400; color: #5d544a; margin-bottom: .45rem; }

.chip-group { display: flex; flex-wrap: wrap; gap: .45rem; }
.chip-opt {
    padding: .36rem .95rem; border: 1px solid rgba(194, 87, 122, .22); border-radius: 999px;
    background: rgba(255, 255, 255, .88); color: #4f4650; cursor: pointer; font-size: .8rem; line-height: 1.35;
    box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
    transition: background .2s, color .2s, border-color .2s, transform .15s, box-shadow .2s;
}
.chip-opt:hover { border-color: #c2577a; background: #fff; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(194, 87, 122, .14); }
.chip-opt small { font-size: .68rem; opacity: .7; margin-left: .2rem; }
.btn-check:checked + .chip-opt {
    background: linear-gradient(135deg, #c95f7e, #b84d6c); border-color: transparent; color: #fff; font-weight: 700;
    box-shadow: 0 5px 12px rgba(176, 74, 104, .3);
}
.btn-check:checked + .chip-opt small { opacity: .9; }
.btn-check:focus-visible + .chip-opt { outline: 3px solid rgba(194, 87, 122, .35); outline-offset: 2px; }
.btn-check:disabled + .chip-opt {
    opacity: .4; cursor: not-allowed; background: rgba(255, 255, 255, .35);
    border-color: transparent; box-shadow: none; color: #9a8f93; transform: none;
}

.form-glass .form-control { border-radius: 10px; border: 1px solid rgba(0, 0, 0, .1); background: rgba(255, 255, 255, .92); font-size: .88rem; }
.form-glass .form-control:focus { border-color: #c2577a; box-shadow: 0 0 0 .2rem rgba(194, 87, 122, .15); }
.form-glass .btn-rose { border-radius: 10px; padding: .55rem 1.6rem !important; background: linear-gradient(135deg, #c95f7e, #b04a68); box-shadow: 0 5px 12px rgba(176, 74, 104, .32); }
.form-glass .btn-rose:hover { color: #fff; filter: brightness(1.06); transform: translateY(-1px); }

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
    border: 1px solid #c2577a;
    background: rgba(255, 255, 255, .9);
    color: #a2405f;
    border-radius: 10px;
    font-weight: 700;
    font-size: .9rem;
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
                <input type="hidden" name="estimated_extra_price" id="estimated_extra_price" value="{{ old('estimated_extra_price', 0) }}">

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

                {{-- kolom pesan hanya muncul jika kapsul "Kartu Ucapan" dipilih --}}
                <div class="mb-3 {{ old('greeting_card') ? '' : 'd-none' }}" id="greeting-wrapper">
                    <label class="form-label">Pesan Kartu Ucapan</label>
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
    const FRESH_TYPE = 'Bunga Fresh';
    const SATIN_TYPE = 'Bunga Lilitan Pita Satin';
    const SATIN_FLOWER = 'Mawar';

    const FLOWER_COLORS_BY_TYPE = {
        [FRESH_TYPE]: {
            'Mawar':       ['Merah', 'Pink', 'Putih', 'Biru'],
            'Lily':        ['Pink', 'Putih', 'Merah Gelap'],
            'Baby Breath': ['Pink', 'Putih'],
            'Peony':       ['Merah', 'Pink', 'Putih', 'Ungu'],
            'Tulip':       ['Pink', 'Putih', 'Ungu'],
            'Krisan':      ['Merah', 'Pink', 'Putih', 'Ungu', 'Kuning'],
        },
    };

    const BLOCKED_COLORS_BY_TYPE = {
        [FRESH_TYPE]: ['Cokelat'],
    };

    const labels = {
        flower_type: 'Tipe bunga',
        flower: 'Jenis bunga',
        color: 'Warna bunga',
        satin_color: 'Warna lilitan pita',
        size: 'Ukuran',
        paper: 'Kertas',
        ribbon: 'Pita',
    };

    function getAllowedColors(selectedType, selectedFlower) {
        const byType = FLOWER_COLORS_BY_TYPE[selectedType];
        if (byType && selectedFlower && Array.isArray(byType[selectedFlower])) {
            return byType[selectedFlower];
        }
        return null;
    }

    function sinkronkanLogikaSatin() {
        const selectedType = document.querySelector('input[name="flower_type"]:checked')?.value || '';
        const isSatin = selectedType === SATIN_TYPE;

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

        const colorInputs = [...document.querySelectorAll('input[name="color"]')];
        const selectedFlower = document.querySelector('input[name="flower"]:checked')?.value || '';
        const allowedColors = getAllowedColors(selectedType, selectedFlower);
        const blockedColors = BLOCKED_COLORS_BY_TYPE[selectedType] || [];

        colorInputs.forEach(input => {
            if (isSatin) {
                input.checked = false;
                input.disabled = true;
            } else {
                const isBlocked = blockedColors.includes(input.value);
                const matchesFlower = !allowedColors || allowedColors.includes(input.value);
                const boleh = !isBlocked && matchesFlower;

                input.disabled = !boleh;
                if (!boleh && input.checked) {
                    input.checked = false;
                }
            }
        });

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

    function sinkronkanKartuUcapan() {
        const wrapper = document.getElementById('greeting-wrapper');
        if (!wrapper) return;
        const kartuDipilih = [...document.querySelectorAll('.extra-check')]
            .some(c => c.checked && c.value === 'Kartu Ucapan');
        wrapper.classList.toggle('d-none', !kartuDipilih);
        if (!kartuDipilih) {
            const ta = wrapper.querySelector('textarea');
            if (ta) ta.value = '';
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
        const hiddenPrice = document.getElementById('estimated_extra_price');
        if (hiddenPrice) hiddenPrice.value = total;
    }

    document.getElementById('form-custom').addEventListener('change', () => {
        sinkronkanLogikaSatin();
        sinkronkanKartuUcapan();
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

        const kartu = form.querySelector('textarea[name="greeting_card"]');
        if (kartu) kartu.value = '';
        const fileInput = document.getElementById('reference_image');
        fileInput.value = '';

        const img = document.getElementById('preview');
        img.src = '';
        img.classList.add('d-none');

        sinkronkanLogikaSatin();
        sinkronkanKartuUcapan();
        hitung();
    });

    sinkronkanLogikaSatin();
    if (!document.getElementById('greeting-wrapper').querySelector('textarea').value) sinkronkanKartuUcapan();
    hitung();
</script>
@endsection