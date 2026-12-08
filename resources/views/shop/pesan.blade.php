@extends('layouts.saflorist')

@section('title', 'Pesan ' . $product->name . ' - Saflorist')
@section('heading', 'Pesan Buket')

@section('content')
<style>
    .btn-back{
        display:flex; align-items:center; justify-content:center; gap:.55rem; width:100%; margin-top:.8rem;
        padding:.65rem 1.2rem; border-radius:999px; font-weight:700; font-size:.92rem; text-decoration:none;
        color:#3d5d4b; background:linear-gradient(120deg,#e4efe8,#cfe0d5);
        border:1px solid rgba(61,93,75,.2); box-shadow:0 4px 12px rgba(61,93,75,.12), inset 0 1px 0 rgba(255,255,255,.8);
        transition:transform .2s, box-shadow .2s, background .2s, color .2s, border-color .2s;
    }
    .btn-back i{font-size:1.05rem; line-height:1; transition:transform .2s}
    .btn-back:hover{
        color:#a2405f; background:#fff; border-color:rgba(194,87,122,.45);
        transform:translateY(-1px); box-shadow:0 8px 18px rgba(162,64,95,.18);
    }
    .btn-back:hover i{transform:translateX(-4px)}
    .btn-back:active{transform:translateY(0)}
    .btn-back:focus-visible{outline:3px solid rgba(194,87,122,.35); outline-offset:2px}
    .pd{padding:.2rem .2rem 0}
    .pd-eyebrow{display:flex; align-items:center; gap:.6rem; font-size:.72rem; font-weight:700; letter-spacing:.28em; text-transform:uppercase; color:#c2577a; margin-bottom:.7rem}
    .pd-eyebrow::after{content:""; flex:1; height:1px; background:linear-gradient(90deg,rgba(194,87,122,.4),transparent)}
    .pd-text{font-family:'Playfair Display',serif; font-size:1.04rem; line-height:1.85; color:#4a3b2f; margin:0 0 .9rem}
    .pd-meta{display:flex; flex-wrap:wrap; gap:.4rem 1.1rem; font-size:.8rem; color:#6f665c}
    .pd-meta i{color:#c2577a; margin-right:.3rem}
    .pd-meta .ok,.pd-meta .ok i{color:#2f7a4a; font-weight:700}
</style>
@php
    // Foto produk: cari di public/images/katalog (slug nama / slug produk), cadangan kolom products.image.
    // Hanya dipakai kalau filenya ada, jadi tidak ada gambar rusak.
    $imgSrc = null;
    $bases  = array_unique(array_filter([
        \Illuminate\Support\Str::slug($product->name),
        \Illuminate\Support\Str::slug(str_replace(["'", '’'], '', $product->name)),
        $product->slug,
    ]));
    foreach ($bases as $base) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file(public_path('images/katalog/' . $base . '.' . $ext))) {
                $imgSrc = asset('images/katalog/' . $base . '.' . $ext);
                break 2;
            }
        }
    }
    if (! $imgSrc && ! empty($product->image)) {
        $clean = ltrim($product->image, '/');
        $rel   = \Illuminate\Support\Str::startsWith($clean, ['images/', 'storage/']) ? $clean : 'storage/' . $clean;
        if (is_file(public_path($rel))) {
            $imgSrc = asset($rel);
        }
    }
@endphp
<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="row g-4 align-items-center mb-4">
                <div class="col-sm-4">
                    <div class="ratio ratio-1x1 rounded-4 overflow-hidden d-flex align-items-center justify-content-center" style="background:#f3e6ea">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" style="object-fit:cover">
                        @else
                            <div class="d-flex align-items-center justify-content-center fs-1" style="color:#c2577a">
                                <i class="bi bi-{{ $product->category->icon ?? 'flower1' }}"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-sm-8">
                    <h3 class="mb-1">{{ $product->name }}</h3>
                    <p class="meta mb-2">{{ $product->category->name ?? 'Buket' }}</p>
                    @if ($product->price_start > 0)
                        <div class="fs-4 fw-bold">Rp {{ number_format($product->price_start, 0, ',', '.') }}</div>
                    @else
                        <div class="fw-bold">Harga dikonfirmasi admin setelah pesanan dibuat</div>
                    @endif
                </div>
            </div>

            {{-- TENTANG BUKET: deskripsi singkat, tanpa kotak --}}
            @php
                $pdKey = strtolower($product->name . ' ' . ($product->category->name ?? ''));
                $pdStories = [
                    'graduation|wisuda'   => 'Dirangkai khusus untuk hari kelulusan, dengan sentuhan manis yang membuat momen wisuda terasa lebih hangat. Hadiah yang pas untuk sahabat, saudara, atau diri sendiri yang baru saja menuntaskan perjalanan panjang.',
                    'snack|camilan'       => 'Bunga dan camilan berpadu dalam satu rangkaian, indah dipandang dan menyenangkan untuk dinikmati. Pilihan praktis untuk kado yang tidak biasa.',
                    'teddy|bear|boneka'   => 'Boneka lucu berpadu dengan bunga cantik, memberi kesan manis dan penuh kasih. Cocok untuk orang tersayang yang suka kejutan hangat.',
                    'box'                 => 'Bunga tertata rapi dalam box, tampil elegan dan siap diberikan tanpa repot. Pas untuk ulang tahun, anniversary, atau sekadar ucapan sayang.',
                    'satin'               => 'Dilipat dari pita satin yang berkilau lembut dan tidak akan layu, jadi bisa disimpan lama sebagai kenang-kenangan.',
                    'sun ?flower|matahari' => 'Hangat dan ceria seperti sinar matahari. Rangkaian yang membawa semangat dan senyum untuk siapa pun yang menerimanya.',
                    'red|crimson|rose|mawar' => 'Nuansa merah yang anggun dan penuh makna, pilihan klasik untuk menyampaikan rasa sayang dan penghargaan.',
                ];
                $pdStory = 'Rangkaian bunga pilihan Saflorist dengan perpaduan warna yang lembut dan pembungkus yang rapi, siap menyampaikan perasaan yang sulit diucapkan.';
                foreach ($pdStories as $pattern => $text) {
                    if (preg_match('/(' . $pattern . ')/', $pdKey)) { $pdStory = $text; break; }
                }
            @endphp
            <div class="pd mb-4">
                <div class="pd-eyebrow"><i class="bi bi-flower1"></i> Tentang buket ini</div>
                <p class="pd-text">
                    @if (! empty($product->description)){{ rtrim($product->description) }} @endif{{ $pdStory }}
                </p>
                <div class="pd-meta">
                    @if ($product->is_ready)
                        <span class="ok"><i class="bi bi-check-circle-fill"></i> Ready stock</span>
                    @else
                        <span><i class="bi bi-clock-history"></i> Dibuat sesuai pesanan</span>
                    @endif
                    <span><i class="bi bi-flower2"></i> Dirangkai manual</span>
                    <span><i class="bi bi-truck"></i> Ambil atau diantar</span>
                </div>
                <div class="mt-3">
                    <a class="wa-ask" target="_blank" rel="noopener"
                       href="{{ 'https://wa.me/' . preg_replace('/\D+/', '', (string) config('services.wa_admin', '6287822707628')) . '?text=' . rawurlencode('Halo admin Saflorist, saya mau bertanya tentang buket ' . $product->name . '.') }}">
                        <i class="bi bi-whatsapp"></i> Tanya admin tentang buket ini
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('shop.order.store', ['product' => $product->slug]) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="qty" class="form-label fw-bold">Jumlah</label>
                    <div class="input-group input-group-lg" style="max-width:220px">
                        <button type="button" class="btn btn-outline-secondary" id="qty-minus" aria-label="Kurangi">−</button>
                        <input type="number" name="qty" id="qty" class="form-control text-center"
                               value="{{ old('qty', 1) }}" min="1" max="99" required>
                        <button type="button" class="btn btn-outline-secondary" id="qty-plus" aria-label="Tambah">+</button>
                    </div>
                </div>

                @if ($product->price_start > 0)
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fs-4 fw-bold" id="total-text">Rp {{ number_format($product->price_start, 0, ',', '.') }}</span>
                    </div>
                @endif

                <button type="submit" class="btn btn-saf w-100 py-2">Lanjut ke Pembayaran</button>
                <a href="{{ route('shop.catalog') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i><span>Kembali ke katalog</span>
                </a>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var qty = document.getElementById('qty');
        var total = document.getElementById('total-text');
        var price = {{ $product->price_start > 0 ? (int) $product->price_start : 'null' }};

        function clamp(v) { v = parseInt(v, 10); if (isNaN(v) || v < 1) v = 1; return v > 99 ? 99 : v; }
        function render() {
            qty.value = clamp(qty.value);
            if (total && price !== null) {
                total.textContent = 'Rp ' + (price * qty.value).toLocaleString('id-ID');
            }
        }

        document.getElementById('qty-minus').addEventListener('click', function () { qty.value = clamp(qty.value) - 1; render(); });
        document.getElementById('qty-plus').addEventListener('click', function () { qty.value = clamp(qty.value) + 1; render(); });
        qty.addEventListener('input', render);
        render();
    })();
</script>
@endpush