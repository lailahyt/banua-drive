// Banua Drive - landing.js (tanpa library)
// Langkah berikutnya menambah modul sendiri di bawah ini:
// langkah 3: navbar (is-scrolled, menu aktif, tutup dengan Esc)
// langkah 5: paralaks hero
// langkah 7: hitung harga (data-count)
// langkah 8: garis rute (getTotalLength)

// ---------- Reveal: elemen [data-anim] muncul saat masuk layar ----------
// Kelas is-visible DITAMBAH saat elemen masuk dan DILEPAS saat keluar layar,
// jadi animasi berulang ketika scroll ke bawah maupun kembali ke atas.
(function () {
    'use strict';

    var SHOW_AT = 0.2; // ambang tampil (20% elemen terlihat)
    var items = document.querySelectorAll('[data-anim]');
    if (!items.length) return;

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

    function showAll() {
        items.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    // Kurangi gerakan, atau browser terlalu lama: semua langsung tampil.
    if (reduced.matches || !('IntersectionObserver' in window)) {
        showAll();
        return;
    }

    // Ambang [0, 0.2]: tampil saat >= 20% terlihat, dilepas hanya saat benar-benar
    // keluar layar. Di antaranya kelas dibiarkan, supaya tidak berkedip di tepi.
    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.intersectionRatio >= SHOW_AT - 0.01) {
                    entry.target.classList.add('is-visible');
                } else if (!entry.isIntersecting) {
                    entry.target.classList.remove('is-visible');
                }
            });
        },
        { threshold: [0, SHOW_AT] }
    );

    items.forEach(function (el) {
        observer.observe(el);
    });

    // Pengguna menyalakan "kurangi gerakan" saat halaman terbuka.
    function onReducedChange(e) {
        if (e.matches) {
            observer.disconnect();
            showAll();
        }
    }
    if (reduced.addEventListener) {
        reduced.addEventListener('change', onReducedChange);
    } else if (reduced.addListener) {
        reduced.addListener(onReducedChange); // Safari lama
    }
})();
