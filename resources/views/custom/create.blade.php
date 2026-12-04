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

    $flowerItems = collect($options['flower'] ?? [])->sortBy(function ($opt) {
        return strtolower(trim($opt->name ?? '')) === 'mix' ? 1 : 0;
    })->values();

    // Normalisasi warna: ganti "Hitam" menjadi "Ungu" & pastikan warna fresh tersedia
    $rawColors = collect($options['color'] ?? [])->map(function ($opt) {
        $name = trim($opt->name ?? '');
        if (strtolower($name) === 'hitam') {
            $opt->name = 'Ungu';
        }
        return $opt;
    });

    $requiredFreshColors = ['Merah', 'Pink', 'Putih', 'Biru', 'Ungu', 'Kuning', 'Merah Gelap', 'Cokelat'];
    $existingLower = $rawColors->map(fn($o) => strtolower(trim($o->name ?? '')))->all();

    foreach ($requiredFreshColors as $idx => $reqColor) {
        if (!in_array(strtolower($reqColor), $existingLower, true)) {
            $rawColors->push((object) [
                'id' => 'extra-col-' . ($idx + 1),
                'name' => $reqColor,
                'extra_price' => 0,
            ]);
        }
    }

    $colorItems = $rawColors->values();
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

/* SPLASH BUKET BUNGA KERTAS COKLAT MUDA MEKAR PERLAHAN (TANPA FRAME & TIDAK BISA DI-SKIP) */
.custom-bloom-splash {
    position: fixed;
    inset: 0;
    z-index: 2000;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: .9rem;
    background: radial-gradient(circle at 50% 45%, #fff8fa 0%, #fce5eb 55%, #f4c8d3 100%);
    overflow: hidden;
    pointer-events: auto;
    user-select: none;
    transition: opacity .7s ease, visibility .7s ease;
}
.custom-bloom-splash.is-done {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.bloom-flower-free {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: buketStageMasuk .65s ease both;
}

.bouquet-svg {
    width: 265px;
    height: 265px;
    overflow: visible;
    filter: drop-shadow(0 16px 26px rgba(130, 82, 58, 0.22));
}

/* Kertas wrapping & pita */
.bouquet-wrap-back {
    transform-box: fill-box;
    transform-origin: center top;
    transform: scaleY(0.55) scaleX(0.75);
    opacity: 0.4;
    animation: wrapMuncul 1.35s cubic-bezier(0.22, 1, 0.36, 1) 0.05s forwards;
}
.bouquet-wrap-front {
    transform-box: fill-box;
    transform-origin: center top;
    transform: scaleY(0.5) scaleX(0.72);
    opacity: 0.45;
    animation: wrapMuncul 1.4s cubic-bezier(0.22, 1, 0.36, 1) 0.15s forwards;
}
.bouquet-ribbon {
    transform-box: fill-box;
    transform-origin: center;
    transform: scale(0.35);
    opacity: 0;
    animation: pitaMuncul 1.1s cubic-bezier(0.22, 1, 0.36, 1) 0.85s forwards;
}

/* Daun & bunga buket mekar perlahan */
.bq-foliage-left {
    transform-box: fill-box;
    transform-origin: 85% 85%;
    transform: scale(0.4) rotate(14deg);
    opacity: 0.4;
    animation: bqMekarKiri 1.75s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
}
.bq-foliage-right {
    transform-box: fill-box;
    transform-origin: 15% 85%;
    transform: scale(0.4) rotate(-14deg);
    opacity: 0.4;
    animation: bqMekarKanan 1.75s cubic-bezier(0.22, 1, 0.36, 1) 0.2s forwards;
}
.bq-bloom-left {
    transform-box: fill-box;
    transform-origin: 75% 85%;
    transform: translate(16px, 14px) scale(0.38) rotate(12deg);
    opacity: 0.5;
    animation: bqBungaKiri 1.8s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
}
.bq-bloom-right {
    transform-box: fill-box;
    transform-origin: 25% 85%;
    transform: translate(-16px, 14px) scale(0.38) rotate(-12deg);
    opacity: 0.5;
    animation: bqBungaKanan 1.8s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
}
.bq-bloom-center {
    transform-box: fill-box;
    transform-origin: center 80%;
    transform: translateY(14px) scale(0.42);
    opacity: 0.55;
    animation: bqBungaTengah 1.85s cubic-bezier(0.22, 1, 0.36, 1) 0.48s forwards;
}
.bq-bud-top {
    transform-box: fill-box;
    transform-origin: center bottom;
    transform: scale(0.35);
    opacity: 0;
    animation: bqKuncupAtas 1.55s cubic-bezier(0.22, 1, 0.36, 1) 0.65s forwards;
}

.bloom-caption {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    letter-spacing: .05em;
    color: var(--green-dark);
    opacity: .9;
}

.bloom-bar-wrap {
    width: 120px;
    height: 3px;
    border-radius: 999px;
    background: rgba(181, 84, 104, .2);
    overflow: hidden;
}

.bloom-bar-fill {
    width: 0%;
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #e58ea0, var(--rose-dark));
    animation: jalanBar 2.25s ease forwards;
}

@keyframes buketStageMasuk {
    0% { opacity: 0; transform: translateY(10px); }
    100% { opacity: 1; transform: translateY(0); }
}
@keyframes wrapMuncul {
    0% { transform: scaleY(0.55) scaleX(0.75); opacity: 0.4; }
    100% { transform: scaleY(1) scaleX(1); opacity: 1; }
}
@keyframes pitaMuncul {
    0% { transform: scale(0.35); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes bqMekarKiri {
    0% { transform: scale(0.4) rotate(14deg); opacity: 0.4; }
    100% { transform: scale(1) rotate(-4deg); opacity: 1; }
}
@keyframes bqMekarKanan {
    0% { transform: scale(0.4) rotate(-14deg); opacity: 0.4; }
    100% { transform: scale(1) rotate(4deg); opacity: 1; }
}
@keyframes bqBungaKiri {
    0% { transform: translate(16px, 14px) scale(0.38) rotate(12deg); opacity: 0.5; }
    100% { transform: translate(0, 0) scale(1) rotate(-3deg); opacity: 1; }
}
@keyframes bqBungaKanan {
    0% { transform: translate(-16px, 14px) scale(0.38) rotate(-12deg); opacity: 0.5; }
    100% { transform: translate(0, 0) scale(1) rotate(3deg); opacity: 1; }
}
@keyframes bqBungaTengah {
    0% { transform: translateY(14px) scale(0.42); opacity: 0.55; }
    100% { transform: translateY(0) scale(1); opacity: 1; }
}
@keyframes bqKuncupAtas {
    0% { transform: scale(0.35); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes jalanBar {
    0% { width: 0%; }
    100% { width: 100%; }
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

{{-- SPLASH BUKET BUNGA KERTAS COKLAT MUDA MEKAR PERLAHAN (TANPA FRAME & TIDAK BISA DI-SKIP) --}}
<div id="custom-bloom-splash" class="custom-bloom-splash" aria-hidden="true">
    <div class="bloom-flower-free">
        <svg class="bouquet-svg" viewBox="0 0 260 260">
            <defs>
                <linearGradient id="bqKraftBack" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#e3c3a3" />
                    <stop offset="100%" stop-color="#c39870" />
                </linearGradient>
                <linearGradient id="bqKraftFront" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#f5e1ca" />
                    <stop offset="58%" stop-color="#e5c39f" />
                    <stop offset="100%" stop-color="#c79c73" />
                </linearGradient>
                <radialGradient id="bqFlowerMain" cx="45%" cy="35%" r="65%">
                    <stop offset="0%" stop-color="#ffd0dc" />
                    <stop offset="55%" stop-color="#e3768d" />
                    <stop offset="100%" stop-color="#ae4259" />
                </radialGradient>
                <radialGradient id="bqFlowerSoft" cx="50%" cy="35%" r="65%">
                    <stop offset="0%" stop-color="#fff0f4" />
                    <stop offset="58%" stop-color="#ed8da2" />
                    <stop offset="100%" stop-color="#ba4b63" />
                </radialGradient>
                <linearGradient id="bqLeafGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#9ab89e" />
                    <stop offset="100%" stop-color="#4e7356" />
                </linearGradient>
                <linearGradient id="bqRibbonGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#df6d85" />
                    <stop offset="100%" stop-color="#a63b52" />
                </linearGradient>
                <filter id="bqShadow" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="4" stdDeviation="3.2" flood-color="#5c3d28" flood-opacity="0.22" />
                </filter>
            </defs>

            <g class="bouquet-wrap-back" filter="url(#bqShadow)">
                <polygon points="130,236 52,116 208,116" fill="url(#bqKraftBack)" />
            </g>
            <g class="bq-foliage-left" filter="url(#bqShadow)">
                <path fill="url(#bqLeafGrad)" d="M108 134 C72 126, 46 98, 42 66 C70 72, 96 96, 108 134 Z" />
                <path fill="url(#bqLeafGrad)" d="M84 140 C52 138, 30 118, 24 94 C48 96, 70 114, 84 140 Z" />
            </g>
            <g class="bq-foliage-right" filter="url(#bqShadow)">
                <path fill="url(#bqLeafGrad)" d="M152 134 C188 126, 214 98, 218 66 C190 72, 164 96, 152 134 Z" />
                <path fill="url(#bqLeafGrad)" d="M176 140 C208 138, 230 118, 236 94 C212 96, 190 114, 176 140 Z" />
            </g>
            <g class="bq-bloom-left" filter="url(#bqShadow)">
                <circle cx="88" cy="108" r="24" fill="url(#bqFlowerSoft)" />
                <circle cx="76" cy="98" r="14" fill="#ffc4d1" opacity="0.75" />
                <circle cx="98" cy="102" r="13" fill="#e67990" opacity="0.7" />
                <circle cx="88" cy="110" r="7" fill="#c75971" />
            </g>
            <g class="bq-bloom-right" filter="url(#bqShadow)">
                <circle cx="172" cy="108" r="24" fill="url(#bqFlowerSoft)" />
                <circle cx="184" cy="98" r="14" fill="#ffc4d1" opacity="0.75" />
                <circle cx="162" cy="102" r="13" fill="#e67990" opacity="0.7" />
                <circle cx="172" cy="110" r="7" fill="#c75971" />
            </g>
            <g class="bq-bloom-center" filter="url(#bqShadow)">
                <circle cx="130" cy="104" r="29" fill="url(#bqFlowerMain)" />
                <path fill="#ffc7d4" opacity="0.8" d="M130 76 C112 78, 102 94, 110 110 C118 122, 142 122, 150 110 C158 94, 148 78, 130 76 Z" />
                <path fill="#e3758c" opacity="0.85" d="M130 85 C118 87, 112 98, 118 109 C123 117, 137 117, 142 109 C148 98, 142 87, 130 85 Z" />
                <circle cx="130" cy="102" r="7" fill="#b6475f" />
            </g>
            <g class="bq-bud-top" filter="url(#bqShadow)">
                <path fill="url(#bqFlowerSoft)" d="M108 78 C98 62, 102 44, 112 36 C120 46, 122 62, 108 78 Z" />
                <path fill="url(#bqFlowerSoft)" d="M152 78 C162 62, 158 44, 148 36 C140 46, 138 62, 152 78 Z" />
            </g>
            <g class="bouquet-wrap-front" filter="url(#bqShadow)">
                <polygon points="130,238 64,132 196,132" fill="url(#bqKraftFront)" />
                <path fill="none" stroke="#fff3e6" stroke-width="1.4" opacity="0.7" d="M130,238 L130,132" />
                <path fill="none" stroke="#b98b61" stroke-width="1" opacity="0.45" d="M97,185 L130,152 L163,185" />
            </g>
            <g class="bouquet-ribbon" filter="url(#bqShadow)">
                <path fill="url(#bqRibbonGrad)" d="M130 162 L106 149 L109 173 Z" />
                <path fill="url(#bqRibbonGrad)" d="M130 162 L154 149 L151 173 Z" />
                <ellipse cx="130" cy="162" rx="9" ry="6" fill="#c95b73" />
                <path fill="none" stroke="#be4e66" stroke-width="4" stroke-linecap="round" d="M126 167 L116 190" />
                <path fill="none" stroke="#be4e66" stroke-width="4" stroke-linecap="round" d="M134 167 L144 190" />
            </g>
        </svg>
    </div>
    <div class="bloom-caption">Merangkai Pesan Custom...</div>
    <div class="bloom-bar-wrap">
        <div class="bloom-bar-fill"></div>
    </div>
</div>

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
                        @php
                            if ($field === 'flower') {
                                $items = $flowerItems;
                            } elseif ($field === 'color') {
                                $items = $colorItems;
                            } else {
                                $items = $options[$info['group']] ?? [];
                            }
                        @endphp
                        <div class="mb-3">
                            <label class="form-label">{{ $info['label'] }}</label>
                            <div class="chip-group">
                                @forelse ($items as $opt)
                                    @php
                                        $displayLabel = $field === 'ribbon'
                                            ? preg_replace('/^pita\s+/i', '', trim($opt->name))
                                            : $opt->name;
                                    @endphp
                                    <input type="radio" class="btn-check" name="{{ $field }}"
                                           id="{{ $field }}-{{ $opt->id }}" value="{{ $opt->name }}"
                                           data-price="{{ $opt->extra_price }}" @checked(old($field) == $opt->name)>
                                    <label class="chip-opt" for="{{ $field }}-{{ $opt->id }}">
                                        {{ $displayLabel }}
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
                            @php
                                $isGreetingChip = strtolower(trim($opt->name)) === 'kartu ucapan';
                            @endphp
                            <input type="checkbox" class="btn-check extra-check" name="extras[]"
                                   id="extra{{ $opt->id }}" value="{{ $opt->name }}"
                                   data-price="{{ $opt->extra_price }}"
                                   data-is-greeting="{{ $isGreetingChip ? '1' : '0' }}"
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

                <div class="mb-3 d-none" id="greeting-card-wrapper">
                    <label class="form-label">Kartu Ucapan</label>
                    <textarea name="greeting_card" id="greeting-card-input" class="form-control" rows="3"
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
    (function initBouquetBloom() {
        const splash = document.getElementById('custom-bloom-splash');
        if (!splash) return;

        const hasValidationErrors = @json($errors->any());
        if (hasValidationErrors) {
            splash.remove();
            return;
        }

        setTimeout(() => {
            splash.classList.add('is-done');
            setTimeout(() => splash.remove(), 750);
        }, 2350);
    })();

    const fmt = n => 'Rp' + n.toLocaleString('id-ID');
    const SATIN_TYPE = 'Bunga Lilitan Pita Satin';
    const FRESH_TYPE = 'Bunga Fresh';
    const ARTIFICIAL_TYPE = 'Bunga Artifisial';
    const SATIN_FLOWER = 'Mawar';

    // Daftar warna yang diizinkan per jenis bunga khusus Bunga Fresh
    const FRESH_FLOWER_COLORS = {
        'tulip': ['putih', 'pink', 'ungu'],
        'mawar': ['merah', 'pink', 'putih', 'biru'],
        'krisan': ['pink', 'merah', 'kuning', 'putih', 'ungu'],
        'baby breath': ['putih', 'pink'],
        'lily': ['putih', 'pink', 'merah gelap'],
        'peony': ['ungu', 'merah', 'pink', 'putih'],
    };

    // Semua warna yang dipakai di Bunga Fresh
    const ALL_FRESH_COLORS = ['merah', 'pink', 'putih', 'biru', 'ungu', 'kuning', 'merah gelap', 'cokelat'];

    const labels = {
        flower_type: 'Tipe bunga',
        flower: 'Jenis bunga',
        color: 'Warna bunga',
        satin_color: 'Warna lilitan pita',
        size: 'Ukuran',
        paper: 'Kertas',
        ribbon: 'Pita',
    };

    function sinkronkanKartuUcapan() {
        const greetingCheck = document.querySelector('.extra-check[data-is-greeting="1"]');
        const wrapper = document.getElementById('greeting-card-wrapper');
        const textarea = document.getElementById('greeting-card-input');

        if (!wrapper || !textarea) return;

        const hasOldGreeting = textarea.value.trim().length > 0;
        const isChecked = Boolean(greetingCheck?.checked);

        if (isChecked || hasOldGreeting) {
            wrapper.classList.remove('d-none');
        } else {
            wrapper.classList.add('d-none');
            textarea.value = '';
        }
    }

    function sinkronkanLogikaSatinDanWarna() {
        const selectedType = document.querySelector('input[name="flower_type"]:checked')?.value || '';
        const selectedFlower = document.querySelector('input[name="flower"]:checked')?.value || '';
        const isSatin = selectedType === SATIN_TYPE;
        const isFresh = selectedType === FRESH_TYPE;
        const isArtificial = selectedType === ARTIFICIAL_TYPE;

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

        const activeFlowerLower = (isSatin ? SATIN_FLOWER : selectedFlower).trim().toLowerCase();
        const allowedFreshColors = FRESH_FLOWER_COLORS[activeFlowerLower] || null;

        const colorInputs = [...document.querySelectorAll('input[name="color"]')];
        colorInputs.forEach(input => {
            const valLower = input.value.trim().toLowerCase();

            if (isSatin) {
                input.checked = false;
                input.disabled = true;
            } else if (isFresh && allowedFreshColors) {
                const allowed = allowedFreshColors.includes(valLower);
                input.disabled = !allowed;
                if (!allowed && input.checked) {
                    input.checked = false;
                }
            } else if (isArtificial) {
                const allowed = ALL_FRESH_COLORS.includes(valLower);
                input.disabled = !allowed;
                if (!allowed && input.checked) {
                    input.checked = false;
                }
            } else {
                input.disabled = false;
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
        sinkronkanLogikaSatinDanWarna();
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

        form.querySelector('textarea[name="greeting_card"]').value = '';
        const fileInput = document.getElementById('reference_image');
        fileInput.value = '';

        const img = document.getElementById('preview');
        img.src = '';
        img.classList.add('d-none');

        sinkronkanLogikaSatinDanWarna();
        sinkronkanKartuUcapan();
        hitung();
    });

    sinkronkanLogikaSatinDanWarna();
    sinkronkanKartuUcapan();
    hitung();
</script>
@endsection