@extends('layouts.saflorist')

@section('title', 'Pembayaran - Saflorist')
@section('heading', 'Pembayaran')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp

<style>
    .pay-box{background:linear-gradient(135deg,#fff7f9,#f3f8f4); border:1px solid rgba(194,87,122,.15); border-radius:20px; padding:1.1rem 1.25rem}
    .pay-row{display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:.5rem 0; border-bottom:1px dashed #efd3da}
    .pay-row:last-child{border-bottom:0}
    .pay-row .lbl{color:var(--muted)}
    .pay-row.now{margin-top:.35rem; padding:.8rem 1rem; border:0; border-radius:14px; background:#fde4ea}
    .pay-row.now .lbl{color:#a2405f; font-weight:700}
    .pay-row.now .val{color:#b0405b; font-size:1.35rem; font-weight:700}
    .pay-row.later .val{color:#3d5d4b; font-weight:700}
    .dp-rules{background:#e4efe8; border:1px solid rgba(61,93,75,.15); border-radius:18px; padding:1rem 1.2rem}
    .dp-rules h6{margin:0 0 .5rem; color:#3d5d4b; font-weight:700}
    .dp-rules ul{margin:0; padding-left:1.1rem; font-size:.88rem; color:#4a5a50}
    .dp-rules li{margin-bottom:.3rem}
    .dp-rules li:last-child{margin-bottom:0}
    .dp-rules .hangus{color:#a2405f; font-weight:700}
    .dp-agree{display:flex; gap:.65rem; align-items:flex-start; padding:.85rem 1rem; border:1px solid rgba(194,87,122,.25); border-radius:14px; background:#fff; cursor:pointer; font-size:.9rem}
    .dp-agree input{margin-top:.2rem; width:1.1rem; height:1.1rem; accent-color:#c2577a; flex:none}
    .dp-agree.is-error{border-color:#dc3545; box-shadow:0 0 0 .2rem rgba(220,53,69,.12)}
    .opt-tipe{display:grid; grid-template-columns:1fr 1fr; gap:.6rem}
    .opt-tipe input{position:absolute; opacity:0; pointer-events:none}
    .opt-tipe label{display:block; cursor:pointer; padding:.75rem .95rem; border:1px solid rgba(194,87,122,.25); border-radius:16px; background:#fff; transition:.2s}
    .opt-tipe label:hover{border-color:#c2577a; transform:translateY(-1px)}
    .opt-tipe input:checked + label{background:linear-gradient(135deg,#c95f7e,#b04a68); border-color:transparent; color:#fff; box-shadow:0 6px 14px rgba(176,74,104,.28)}
    .opt-tipe input:focus-visible + label{outline:3px solid rgba(194,87,122,.35); outline-offset:2px}
    .opt-tipe .t{font-weight:700}
    .opt-tipe .n{font-size:.82rem; opacity:.85}
    @media (max-width:480px){.opt-tipe{grid-template-columns:1fr}}
    #bayar:disabled{opacity:.55; cursor:not-allowed; transform:none; box-shadow:none}
</style>

<div class="row justify-content-center py-2">
    <div class="col-lg-8 col-md-10">
        <div class="card-saf p-4 p-md-5">

            <div class="mb-4">
                <h3 class="mb-1">Pembayaran Pesanan {{ $orderId }}</h3>
                <p class="meta mb-0">
                    @if ($h['isDp'])
                        Bayar DP 50% dulu supaya pesanan bunga Anda bisa diproses.
                    @else
                        DP sudah diterima. Lunasi sisa tagihan untuk menyelesaikan pesanan.
                    @endif
                </p>
            </div>

            @if ($h['isDp'])
                <div class="opt-tipe mb-3 position-relative" role="radiogroup" aria-label="Pilih jenis pembayaran">
                    <div>
                        <input type="radio" name="tipe" id="tipe-dp" value="dp" checked>
                        <label for="tipe-dp">
                            <div class="t">Bayar DP 50%</div>
                            <div class="n">{{ $rp($h['amount']) }} dulu, sisa dilunasi nanti</div>
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="tipe" id="tipe-lunas" value="lunas">
                        <label for="tipe-lunas">
                            <div class="t">Bayar Lunas</div>
                            <div class="n">{{ $rp($h['sisa']) }} sekaligus</div>
                        </label>
                    </div>
                </div>
            @endif

            <div class="pay-box mb-4">
                <div class="pay-row">
                    <span class="lbl">Order ID</span>
                    <span class="fw-bold">#{{ $orderId }}</span>
                </div>
                <div class="pay-row">
                    <span class="lbl">Total pesanan</span>
                    <span class="fw-bold">{{ $rp($h['total']) }}</span>
                </div>
                @if ($h['paid'] > 0)
                    <div class="pay-row">
                        <span class="lbl">Sudah dibayar</span>
                        <span class="fw-bold">{{ $rp($h['paid']) }}</span>
                    </div>
                @endif
                <div class="pay-row now">
                    <span class="lbl" id="lbl-now">{{ $h['isDp'] ? 'DP 50% dibayar sekarang' : 'Sisa pelunasan' }}</span>
                    <span class="val" id="val-now">{{ $rp($h['amount']) }}</span>
                </div>
                @if ($h['isDp'])
                    <div class="pay-row later" id="row-later">
                        <span class="lbl">Sisa 50% (dilunasi setelahnya)</span>
                        <span class="val">{{ $rp($h['sisaNanti']) }}</span>
                    </div>
                @endif
            </div>

            @if ($h['isDp'])
                <div id="dp-extra">
                <div class="dp-rules mb-3">
                    <h6><i class="bi bi-info-circle me-1"></i>Aturan DP</h6>
                    <ul>
                        <li>DP 50% dari total pesanan wajib dibayar sebelum pesanan diproses.</li>
                        <li>Setelah DP masuk, admin mulai memproses pesanan dan mencatat sisa 50% yang harus dilunasi.</li>
                        <li>Sisa pembayaran dilunasi sebelum pesanan diambil atau diantar.</li>
                        <li>Batal sebelum membayar DP: pesanan dibatalkan biasa, tanpa biaya.</li>
                        <li class="hangus">Batal oleh pelanggan setelah DP dibayar: DP hangus dan tidak dikembalikan.</li>
                    </ul>
                </div>

                <label class="dp-agree mb-3" id="agree-wrap" for="agree">
                    <input type="checkbox" id="agree">
                    <span>Saya sudah membaca dan setuju dengan aturan DP di atas.</span>
                </label>
                </div>
            @endif

            <button id="bayar" class="btn btn-saf w-100 py-2" @if ($h['isDp']) disabled @endif>
                {{ $h['isDp'] ? 'Bayar DP Sekarang' : 'Bayar Sisa Sekarang' }}
            </button>

            <div id="pesan-bayar" class="alert alert-warning d-none mt-3 mb-0" role="status"></div>

            <p class="mt-3 mb-0 meta text-center">
                Pembayaran aman melalui Midtrans
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    // halaman tujuan setelah bayar / popup ditutup: detail pesanan (ada pelacakan statusnya)
    const urlPesanan = "{{ route('orders.show', $orderDbId) }}";
    const urlToken   = "{{ route('payment.token', $orderDbId) }}";
    const urlSync    = "{{ route('payment.sync', $orderDbId) }}";

    // minta server mengecek status ke Midtrans, lalu pindah halaman (tetap pindah walau gagal)
    function selesai() {
        fetch(urlSync, { method: 'POST', headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'Accept': 'application/json' } })
            .catch(function () {})
            .finally(function () { window.location.href = urlPesanan; });
    }
    const bisaPilih = {{ $h['isDp'] ? 'true' : 'false' }};
    const RP = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const nominal = { dp: {{ $h['amount'] }}, lunas: {{ $h['sisa'] }} };
    const tipeTerpilih = () => (document.querySelector('input[name="tipe"]:checked') || {}).value || 'lunas';
    // DP wajib setuju aturan; bayar lunas tidak
    const perluSetuju = () => bisaPilih && tipeTerpilih() === 'dp';
    const tombol = document.getElementById('bayar');
    const pesan  = document.getElementById('pesan-bayar');
    const cek    = document.getElementById('agree');

    function tampilPesan(html) {
        pesan.innerHTML = html;
        pesan.classList.remove('d-none');
    }

    // tampilan menyesuaikan pilihan: DP (butuh centang) atau Lunas
    function sinkron() {
        if (!bisaPilih) return;
        const dp = tipeTerpilih() === 'dp';
        document.getElementById('dp-extra').classList.toggle('d-none', !dp);
        document.getElementById('row-later').classList.toggle('d-none', !dp);
        document.getElementById('lbl-now').textContent = dp ? 'DP 50% dibayar sekarang' : 'Total dibayar sekarang (lunas)';
        document.getElementById('val-now').textContent = RP(dp ? nominal.dp : nominal.lunas);
        tombol.textContent = dp ? 'Bayar DP Sekarang' : 'Bayar Lunas Sekarang';
        tombol.disabled = dp && !(cek && cek.checked);
        pesan.classList.add('d-none');
    }
    document.querySelectorAll('input[name="tipe"]').forEach(r => r.addEventListener('change', sinkron));
    if (cek) {
        cek.addEventListener('change', function () {
            tombol.disabled = !cek.checked;
            document.getElementById('agree-wrap').classList.remove('is-error');
        });
    }
    sinkron();

    tombol.onclick = async function () {
        if (perluSetuju() && !(cek && cek.checked)) {
            document.getElementById('agree-wrap').classList.add('is-error');
            tampilPesan('Centang persetujuan aturan DP dulu sebelum membayar.');
            return;
        }

        tombol.disabled = true;
        pesan.classList.add('d-none');

        let token;
        try {
            const res = await fetch(urlToken, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ type: bisaPilih ? tipeTerpilih() : 'lunas', agree: perluSetuju() ? cek.checked : true }),
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error((data.errors && data.errors.agree && data.errors.agree[0]) || data.message || 'Gagal menyiapkan pembayaran.');
            }
            token = data.token;
        } catch (e) {
            tombol.disabled = perluSetuju() && !(cek && cek.checked);
            tampilPesan(e.message || 'Gagal menyiapkan pembayaran, coba lagi.');
            return;
        }

        snap.pay(token, {
            onSuccess: function () { selesai(); },
            onPending: function () { selesai(); },
            onError: function (r) {
                tombol.disabled = false;
                tampilPesan('Pembayaran gagal, silakan coba lagi.');
                console.log(r);
            },
            // popup ditutup sebelum selesai: tetap di halaman ini, tombol aktif lagi
            onClose: function () {
                tombol.disabled = false;
                tampilPesan('Pembayaran belum diselesaikan. Klik tombol bayar untuk melanjutkan, atau lihat pesananmu di <a href="' + urlPesanan + '">halaman pesanan</a>.');
            }
        });
    };
</script>
@endpush