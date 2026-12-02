// public/js/splash.js
document.addEventListener("DOMContentLoaded", function () {
    // Cegah dijalankan dua kali kalau script tidak sengaja ter-load ganda
    if (window.__splashInit) return;
    window.__splashInit = true;

    const splash = document.getElementById('splash-screen');
    if (!splash) return;

    const rand = (min, max) => Math.random() * (max - min) + min;
    const pick = (arr) => arr[Math.floor(Math.random() * arr.length)];

    // Palet warna kelopak: [warna pangkal, warna ujung]
    const palette = [
        ['#F5C8D0', '#FCE8EB'],
        ['#D36B7A', '#F0A3AE'],
        ['#E58C99', '#F8CDD3'],
        ['#FCE8EB', '#ffffff'],
        ['#C25A69', '#E9A0AB']
    ];

    try {
        // --- 1. Cincin kelopak mekar di sekitar logo ---
        const ringsBox = document.getElementById('bloom-rings');
        if (ringsBox) {
            const buildRing = (cls, count, radius, w, h, baseDelay, offset) => {
                const ring = document.createElement('div');
                ring.className = 'bloom-ring ' + cls;
                for (let i = 0; i < count; i++) {
                    const p = document.createElement('div');
                    const c = pick(palette);
                    p.className = 'bloom-petal';
                    p.style.setProperty('--angle', `${(360 / count) * i + offset}deg`);
                    p.style.setProperty('--radius', `${radius + rand(-8, 8)}px`);
                    p.style.setProperty('--w', `${w + rand(-3, 4)}px`);
                    p.style.setProperty('--h', `${h + rand(-6, 8)}px`);
                    p.style.setProperty('--c1', c[0]);
                    p.style.setProperty('--c2', c[1]);
                    p.style.setProperty('--op', cls === 'inner' ? 0.9 : 0.6);
                    p.style.setProperty('--delay', `${baseDelay + i * 0.06}s`);
                    ring.appendChild(p);
                }
                ringsBox.appendChild(ring);
            };
            buildRing('outer', 20, 270, 18, 34, 0.5, 9);
            buildRing('inner', 12, 185, 28, 52, 0.3, 0);
        }

        // --- 2. Hiasan kipas kelopak di 4 sudut layar ---
        const cornerBox = document.getElementById('corner-decor');
        if (cornerBox) {
            // arah kipas menuju ke tengah layar
            const corners = { tl: 135, tr: 225, bl: 45, br: 315 };
            Object.keys(corners).forEach((key, ci) => {
                const corner = document.createElement('div');
                corner.className = 'corner ' + key;
                const base = corners[key];
                const total = 11;
                for (let i = 0; i < total; i++) {
                    const t = i / (total - 1);            // 0..1
                    const spread = -62 + t * 124;          // -62..62 derajat
                    const mid = 1 - Math.abs(t - 0.5) * 2; // tengah = paling panjang
                    const len = 90 + mid * 150 + rand(-12, 12);
                    const c = pick(palette);
                    const p = document.createElement('div');
                    p.className = 'corner-petal';
                    p.style.setProperty('--angle', `${base + spread}deg`);
                    p.style.setProperty('--len', `${len}px`);
                    p.style.setProperty('--w', `${len * 0.3}px`);
                    p.style.setProperty('--c1', c[0]);
                    p.style.setProperty('--c2', c[1]);
                    p.style.setProperty('--op', (0.45 + mid * 0.4).toFixed(2));
                    p.style.setProperty('--sway', `${rand(2, 5) * (i % 2 ? 1 : -1)}deg`);
                    p.style.setProperty('--delay', `${0.15 + ci * 0.12 + i * 0.05}s`);
                    corner.appendChild(p);
                }
                cornerBox.appendChild(corner);
            });
        }

        // --- 3. Kelopak jatuh berayun ---
        const petalsContainer = document.getElementById('petals-container');
        if (petalsContainer) {
            const numberOfPetals = 32;
            for (let i = 0; i < numberOfPetals; i++) {
                const petal = document.createElement('div');
                const c = pick(palette);
                const size = rand(10, 24);
                petal.className = 'petal';
                petal.style.width = `${size}px`;
                petal.style.height = `${size * 1.3}px`;
                petal.style.left = `${rand(0, 100)}vw`;
                petal.style.setProperty('--c1', c[0]);
                petal.style.setProperty('--c2', c[1]);
                petal.style.setProperty('--drift', `${rand(-160, 160)}px`);
                petal.style.setProperty('--spin', `${rand(300, 720)}deg`);
                petal.style.animationDuration = `${rand(5, 9)}s`;
                petal.style.animationDelay = `${rand(0, 5)}s`;
                petalsContainer.appendChild(petal);
            }
        }

        // --- 4. Kilau kecil ---
        for (let i = 0; i < 16; i++) {
            const s = document.createElement('div');
            s.className = 'sparkle';
            s.style.left = `${rand(5, 95)}%`;
            s.style.top = `${rand(8, 92)}%`;
            s.style.animationDuration = `${rand(1.8, 3.6)}s`;
            s.style.animationDelay = `${rand(0, 3)}s`;
            splash.appendChild(s);
        }
    } catch (error) {
        console.error("Animasi splash gagal dimuat:", error);
    }

    // --- 5. Sembunyikan splash screen setelah 3,4 detik ---
    setTimeout(function () {
        splash.classList.add('splash-hidden');
        setTimeout(() => { splash.style.display = 'none'; }, 900); // sama dengan durasi transisi CSS
    }, 3400);
});