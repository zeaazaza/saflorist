    {{-- Tombol WhatsApp admin. Pasang dengan @include('partials.wa-float') sebelum </body>.
        Nomor: config('services.wa_admin') atau WA_ADMIN di .env; bawaannya nomor admin Saflorist. --}}
    @php
        $waNomor = preg_replace('/\D+/', '', (string) config('services.wa_admin', '6287822707628'));
        $waPesan = $waText ?? ('Halo admin Saflorist, saya ' . (auth()->check() ? auth()->user()->name . ' ' : '') . 'mau bertanya.');
        $waUrl   = 'https://wa.me/' . $waNomor . '?text=' . rawurlencode($waPesan);
    @endphp

    @once
    <style>
        /* tombol melayang: hijau tua (palet navbar) + ikon bulat mawar (palet tombol utama) */
        .wa-float {
            position: fixed; right: 16px; bottom: 18px; z-index: 1000;
            display: inline-flex; align-items: center; gap: .6rem; padding: .42rem 1.05rem .42rem .42rem;
            border-radius: 999px; text-decoration: none; font-weight: 700; font-size: .88rem; line-height: 1; letter-spacing: .01em;
            color: #fff; background: linear-gradient(135deg, #3d5d4b, #2a4a38);
            box-shadow: 0 12px 26px rgba(42, 74, 56, .42), 0 0 0 3px rgba(255, 255, 255, .88);
            transition: transform .2s, box-shadow .2s, filter .2s;
        }
        .wa-float .wa-ico {
            width: 38px; height: 38px; flex: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #c2577a, #a2405f); box-shadow: 0 3px 8px rgba(162, 64, 95, .45);
        }
        .wa-float .wa-ico i { font-size: 1.2rem; line-height: 1; }
        .wa-float small { display: block; font-size: .6rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #cfe0d5; margin-bottom: 3px; }
        .wa-float:hover { color: #fff; transform: translateY(-3px); filter: brightness(1.08); box-shadow: 0 16px 30px rgba(42, 74, 56, .5), 0 0 0 3px #fff; }
        @media (max-width: 575.98px) {
            .wa-float { padding: .4rem; right: 14px; bottom: 16px; }
            .wa-float .wa-txt { display: none; }
            .wa-float .wa-ico { width: 46px; height: 46px; }
            .wa-float .wa-ico i { font-size: 1.45rem; }
        }
        /* tombol "tanya admin" di dalam halaman */
        .wa-ask {
            display: inline-flex; align-items: center; gap: .55rem; padding: .3rem 1rem .3rem .3rem; border-radius: 999px;
            font-size: .82rem; font-weight: 700; text-decoration: none; color: #2f4a3f;
            background: linear-gradient(120deg, #e4efe8, #cfe0d5); border: 1px solid rgba(61, 93, 75, .28);
            box-shadow: 0 3px 10px rgba(61, 93, 75, .12);
            transition: background .2s, color .2s, transform .2s, border-color .2s;
        }
        .wa-ask i {
            width: 28px; height: 28px; flex: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
            font-size: .95rem; color: #fff; background: linear-gradient(135deg, #c2577a, #a2405f);
        }
        .wa-ask:hover { background: #3d5d4b; color: #fff; border-color: transparent; transform: translateY(-1px); }
    </style>
    @endonce

    {{-- tidak ditampilkan di halaman pembayaran supaya tidak tertekan tidak sengaja --}}
    @unless (request()->routeIs('payment.*', 'checkout.*'))
        <a href="{{ $waUrl }}" class="wa-float" target="_blank" rel="noopener" aria-label="Tanya admin lewat WhatsApp">
            <span class="wa-ico"><i class="bi bi-whatsapp"></i></span>
            <span class="wa-txt"><small>Ada pertanyaan?</small>Tanya Admin</span>
        </a>
    @endunless