@php
    // Pakai: @include('orders.partials.progress')  (membaca variabel $order dari halaman induk)
    $cur   = $order->status ?? '';
    $batal = $cur === 'dibatalkan';

    $steps = [
        ['Dipesan',      'bi-bag-check'],
        ['Dikonfirmasi', 'bi-check2-circle'],
        ['Diproses',     'bi-scissors'],
        ['Siap',         'bi-gift'],
        ['Selesai',      'bi-stars'],
    ];

    // Peta status database -> urutan langkah. Tambahkan alias di sini jika nama status berbeda.
    $map = [
        'dipesan' => 0, 'menunggu' => 0, 'menunggu_konfirmasi' => 0, 'pending' => 0,
        'dikonfirmasi' => 1,
        'diproses' => 2, 'dikerjakan' => 2,
        'siap' => 3, 'siap_diambil' => 3, 'siap_diantar' => 3, 'dikirim' => 3, 'diantar' => 3,
        'selesai' => 4,
    ];
    // status lain (menunggu_pembayaran, dp_diterima, lunas) mengikuti OrderService::stage()
    $idx = $map[$cur] ?? \App\Services\OrderService::stage($cur);
@endphp

@once
<style>
    .fl-steps { list-style: none; display: flex; margin: 1rem 0 0; padding: 0; position: relative; z-index: 1; overflow-x: auto; scrollbar-width: none; }
    .fl-steps::-webkit-scrollbar { display: none; }
    .fl-steps li { flex: 1 1 0; min-width: 78px; text-align: center; position: relative; font-size: .78rem; font-weight: 700; color: var(--muted, #8c7173); }
    .fl-steps li::before { content: ""; position: absolute; top: 17px; left: -50%; width: 100%; height: 3px; background: var(--line, #f0dfe2); z-index: 0; }
    .fl-steps li:first-child::before { display: none; }
    .fl-steps li.done::before, .fl-steps li.now::before { background: linear-gradient(90deg, var(--pink-mid, #f5c8d0), var(--pink, #d36b7a)); }
    .fl-steps .dot { position: relative; z-index: 1; width: 36px; height: 36px; margin: 0 auto .35rem; border-radius: 50%; display: grid; place-items: center;
                     background: #fff; border: 2px solid var(--line, #f0dfe2); color: var(--muted, #8c7173); font-size: 1rem; transition: all .3s; }
    .fl-steps li.done .dot { background: var(--pink-soft, #fce8eb); border-color: var(--pink-mid, #f5c8d0); color: var(--pink-dark, #c25a69); }
    .fl-steps li.now .dot { background: linear-gradient(135deg, var(--pink, #d36b7a), var(--pink-dark, #c25a69)); border-color: transparent; color: #fff;
                            box-shadow: 0 0 0 5px rgba(211, 107, 122, .2); }
    .fl-steps li.done, .fl-steps li.now { color: var(--green, #2c4c3b); }
    .fl-cancel { margin-top: 1rem; display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .9rem; border-radius: 999px; background: #fadbd8; color: #a93226; font-weight: 700; font-size: .85rem; }
</style>
@endonce

@if ($batal)
    <div class="fl-cancel"><i class="bi bi-x-circle"></i> Pesanan dibatalkan</div>
@else
    <ol class="fl-steps" aria-label="Progres pesanan">
        @foreach ($steps as $i => $st)
            <li class="{{ $i < $idx ? 'done' : ($i === $idx ? 'now' : '') }}" @if ($i === $idx) aria-current="step" @endif>
                <span class="dot"><i class="bi {{ $i < $idx ? 'bi-check-lg' : $st[1] }}"></i></span>
                {{ $st[0] }}
            </li>
        @endforeach
    </ol>
@endif