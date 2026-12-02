// public/js/flower-curtain.js
// Transisi tirai bunga setelah login. Muat file ini di <head> layout dashboard
// (tanpa defer/async) agar layar langsung tertutup sebelum dashboard terlihat.
(function () {
    var KEY = 'fc_login';        // diset di halaman login saat form disubmit
    var MAX_AGE = 15000;         // flag hanya berlaku 15 detik

    var stamp = 0;
    try {
        stamp = parseInt(sessionStorage.getItem(KEY) || '0', 10);
        sessionStorage.removeItem(KEY); // sekali pakai: refresh tidak memutar ulang
    } catch (e) {}

    // Untuk uji coba: buka /admin/dashboard?fc=1 agar transisi selalu diputar
    var force = /[?&]fc=1(&|$)/.test(window.location.search);
    // Cadangan: datang langsung dari halaman login (referrer /masuk atau /login),
    // hanya pada navigasi baru (bukan refresh / tombol back).
    var fromLogin = false;
    try {
        var nav = performance.getEntriesByType('navigation')[0];
        var isFresh = !nav || nav.type === 'navigate';
        var refPath = document.referrer ? new URL(document.referrer).pathname : '';
        fromLogin = isFresh && /^\/(masuk|login)\/?$/.test(refPath);
    } catch (e) {}

    var flagOk = stamp && (Date.now() - stamp) <= MAX_AGE;
    if (!force && !flagOk && !fromLogin) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var root = document.documentElement;
    root.classList.add('fc-pending');

    // pengaman: apa pun yang terjadi, layar tidak boleh tertutup selamanya
    setTimeout(function () {
        root.classList.remove('fc-pending');
        var o = document.getElementById('flower-curtain');
        if (o) o.remove();
    }, 7000);

    var rand = function (a, b) { return Math.random() * (b - a) + a; };
    var pick = function (arr) { return arr[Math.floor(Math.random() * arr.length)]; };

    var petalColors = [
        ['#D36B7A', '#F3A9B4'],
        ['#E58C99', '#FBD3D9'],
        ['#C25A69', '#EC9DA8'],
        ['#F5C8D0', '#FFF4F6']
    ];
    var bgColors = [
        ['#FBE4E8', '#F6CBD3'],
        ['#FDEBEE', '#F9D5DB']
    ];

    function build() {
        var vw = window.innerWidth;
        var vh = window.innerHeight;
        var cell = vw < 768 ? 140 : 220; // sel lebih besar = elemen lebih sedikit = lebih ringan
        var cols = Math.ceil(vw / cell) + 1;
        var rows = Math.ceil(vh / cell) + 1;
        var offX = (vw - (cols - 1) * cell) / 2 - cell / 2;
        var offY = (vh - (rows - 1) * cell) / 2 - cell / 2;

        var overlay = document.createElement('div');
        overlay.id = 'flower-curtain';
        overlay.style.setProperty('--cell', cell + 'px');

        var HOLD = 0.6;     // detik: bunga masih kuncup
        var WAVE = 0.9;     // detik: waktu tirai terbuka dari tengah ke tepi
        var maxDelay = 0;
        var frag = document.createDocumentFragment();

        for (var r = 0; r < rows; r++) {
            for (var c = 0; c < cols; c++) {
                var el = document.createElement('div');
                el.className = 'fc-cell';
                el.style.left = (offX + c * cell) + 'px';
                el.style.top = (offY + r * cell) + 'px';

                // makin jauh dari tengah horizontal, makin lambat mekarnya (efek tirai)
                var cx = offX + c * cell + cell / 2;
                var dx = Math.abs(cx - vw / 2) / (vw / 2);
                var d = HOLD + dx * WAVE + rand(0, 0.14);
                if (d > maxDelay) maxDelay = d;
                el.style.setProperty('--d', d.toFixed(3) + 's');

                var bg = bgColors[(r + c) % 2];
                var bgEl = document.createElement('div');
                bgEl.className = 'fc-bg';
                bgEl.style.setProperty('--bg1', bg[0]);
                bgEl.style.setProperty('--bg2', bg[1]);
                el.appendChild(bgEl);

                var col = pick(petalColors);

                // 8 kelopak luar
                for (var i = 0; i < 8; i++) {
                    var p = document.createElement('div');
                    p.className = 'fc-petal';
                    p.style.setProperty('--a', (i * 45) + 'deg');
                    p.style.setProperty('--w', (cell * 0.27) + 'px');
                    p.style.setProperty('--h', (cell * 0.5) + 'px');
                    p.style.setProperty('--c1', col[0]);
                    p.style.setProperty('--c2', col[1]);
                    el.appendChild(p);
                }
                // 4 kelopak dalam pendek (sebelumnya 6): cukup untuk kesan berlapis
                for (var j = 0; j < 4; j++) {
                    var q = document.createElement('div');
                    q.className = 'fc-petal';
                    q.style.setProperty('--a', (j * 90 + 45) + 'deg');
                    q.style.setProperty('--w', (cell * 0.2) + 'px');
                    q.style.setProperty('--h', (cell * 0.32) + 'px');
                    q.style.setProperty('--c1', '#FFF4F6');
                    q.style.setProperty('--c2', col[1]);
                    el.appendChild(q);
                }

                var core = document.createElement('div');
                core.className = 'fc-core';
                el.appendChild(core);

                frag.appendChild(el);
            }
        }

        overlay.appendChild(frag);
        document.body.appendChild(overlay);

        // overlay sudah menutup layar, sekarang penutup sementara boleh dilepas
        requestAnimationFrame(function () { root.classList.remove('fc-pending'); });

        // bersihkan setelah animasi selesai
        setTimeout(function () {
            overlay.remove();
        }, (maxDelay + 1.4) * 1000);
    }

    // Kalau script dipanggil di dalam <body>, langsung bangun overlay
    // (tidak menunggu Chart.js dkk selesai dimuat). Kalau di <head>, tunggu body ada.
    if (document.body) {
        build();
    } else {
        document.addEventListener('DOMContentLoaded', build);
    }
})();