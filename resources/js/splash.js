// public/js/splash.js
document.addEventListener("DOMContentLoaded", function() {
    // Waktu tampil splash screen (3 detik)
    setTimeout(function() {
        const splash = document.getElementById('splash-screen');
        if (splash) {
            splash.classList.add('splash-hidden');
        }
    }, 3000); 
});