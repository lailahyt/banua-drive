// Banua Drive - landing.js (tanpa library)
// Langkah berikutnya menambah modul sendiri di bawah ini:
// langkah 7: hitung harga (data-count) - sudah ada, lihat "Hitung harga" di bawah
// langkah 8: garis rute (getTotalLength) - sudah ada, lihat "Garis rute" di bawah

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

// ---------- Navbar ----------
// 1) kelas is-scrolled setelah scroll > 40 px (dibatasi requestAnimationFrame)
// 2) menu aktif mengikuti section yang sedang tampil (IntersectionObserver)
// 3) menu HP: tutup dengan Esc dan saat tautan diklik (bootstrap.Collapse)
(function () {
  'use strict';

  var nav = document.getElementById('bd-navbar');
  if (!nav) return;

  var links = Array.prototype.slice.call(nav.querySelectorAll('.nav-link[href^="#"]'));
  var sections = Array.prototype.slice.call(document.querySelectorAll('section[id]'));

  // Section yang tidak punya menu sendiri ikut menyalakan menu terdekat.
  var SECTION_TO_LINK = { keunggulan: 'beranda' };

  var current = 'beranda'; // menurut observer
  var atBottom = false; // di dasar halaman, footer pendek tidak pernah sampai garis amati

  function render() {
    var id = atBottom ? 'kontak' : current;
    links.forEach(function (a) {
      var on = a.getAttribute('href') === '#' + id;
      a.classList.toggle('active', on);
      if (on) {
        a.setAttribute('aria-current', 'location');
      } else {
        a.removeAttribute('aria-current');
      }
    });
  }

  // --- is-scrolled ---
  var ticking = false;

  function onScroll() {
    ticking = false;
    nav.classList.toggle('is-scrolled', window.scrollY > 40);
    atBottom =
      window.scrollY > 0 &&
      window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
    render();
  }

  window.addEventListener(
    'scroll',
    function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(onScroll);
      }
    },
    { passive: true }
  );
  onScroll();

  // --- menu aktif ---
  // Garis amati setebal 1% di 45% tinggi layar: section yang memotong garis itu aktif.
  if ('IntersectionObserver' in window) {
    var spy = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            current = SECTION_TO_LINK[entry.target.id] || entry.target.id;
          }
        });
        render();
      },
      { rootMargin: '-45% 0px -54% 0px', threshold: 0 }
    );
    sections.forEach(function (s) {
      spy.observe(s);
    });
  }

  // --- menu HP ---
  var menu = document.getElementById('bd-menu');
  var toggler = nav.querySelector('.navbar-toggler');

  if (menu && toggler && window.bootstrap) {
    var collapse = window.bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false });

    var closeMenu = function () {
      if (menu.classList.contains('show')) collapse.hide();
    };

    Array.prototype.forEach.call(menu.querySelectorAll('a'), function (a) {
      a.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menu.classList.contains('show')) {
        collapse.hide();
        toggler.focus();
      }
    });

    // aria-expanded diurus Bootstrap; label ikut berganti.
    menu.addEventListener('show.bs.collapse', function () {
      toggler.setAttribute('aria-label', 'Tutup menu');
    });
    menu.addEventListener('hide.bs.collapse', function () {
      toggler.setAttribute('aria-label', 'Buka menu');
    });
  }
})();

// ---------- Paralaks hero ----------
// Mobil bergeser turun pelan saat halaman di-scroll, maksimal 40 px. Hanya di
// layar 992 px ke atas, dibatasi requestAnimationFrame, dan mati bila pengguna
// memilih "kurangi gerakan". Transform dipasang di .bd-hero-car; gerak masuk dan
// naik-turun ada di pembungkus dalamnya, jadi tidak saling menimpa.
(function () {
  'use strict';

  var hero = document.getElementById('beranda');
  var car = hero && hero.querySelector('.bd-hero-car');
  if (!car) return;

  var MAX_SHIFT = 40; // px
  var MAX_RANGE = 400; // jarak scroll (px) sampai pergeseran penuh
  var desktop = window.matchMedia('(min-width: 992px)');
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  var ticking = false;
  var active = false;

  function update() {
    ticking = false;
    var range = Math.min(hero.offsetHeight || MAX_RANGE, MAX_RANGE);
    var p = Math.min(Math.max(window.scrollY / range, 0), 1);
    car.style.transform = 'translate3d(0,' + (p * MAX_SHIFT).toFixed(2) + 'px,0)';
  }

  function onScroll() {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  }

  function sync() {
    var on = desktop.matches && !reduced.matches;
    if (on === active) return;
    active = on;
    if (on) {
      window.addEventListener('scroll', onScroll, { passive: true });
      update();
    } else {
      window.removeEventListener('scroll', onScroll);
      car.style.transform = '';
    }
  }

  [desktop, reduced].forEach(function (mq) {
    if (mq.addEventListener) {
      mq.addEventListener('change', sync);
    } else if (mq.addListener) {
      mq.addListener(sync); // Safari lama
    }
  });
  sync();
})();

// ---------- Hitung harga (Armada) ----------
// Angka harga naik dari 0 ke nilai aslinya (800 ms) setiap kali kartu masuk layar.
// Isi HTML awal sudah harga akhir, jadi tanpa JavaScript atau dengan "kurangi gerakan"
// angka tetap benar. Saat keluar layar angka dikembalikan ke harga akhir.
(function () {
  'use strict';

  var els = Array.prototype.slice.call(document.querySelectorAll('[data-count]'));
  if (!els.length || !('IntersectionObserver' in window)) return;

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduced.matches) return;

  var DURATION = 800; // ms
  var SHOW_AT = 0.6; // harga terlihat 60% sebelum mulai berhitung

  function format(n) {
    return 'Rp' + String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function target(el) {
    return Number(el.getAttribute('data-count')) || 0;
  }

  function stop(el) {
    if (el._raf) {
      window.cancelAnimationFrame(el._raf);
      el._raf = 0;
    }
  }

  function reset(el) {
    stop(el);
    el._on = false;
    el.textContent = format(target(el));
  }

  function run(el) {
    stop(el);
    var end = target(el);
    if (!end || reduced.matches) return;

    // Kunci lebar sekali (saat isinya masih harga akhir) supaya "/ hari" tidak bergeser.
    if (!el._w) {
      el._w = el.offsetWidth;
      el.style.minWidth = el._w + 'px';
    }

    var start = null;
    el.textContent = format(0);

    function step(now) {
      if (start === null) start = now;
      var p = Math.min((now - start) / DURATION, 1);
      var eased = 1 - Math.pow(1 - p, 3); // melambat di akhir
      el.textContent = format(end * eased);
      if (p < 1) {
        el._raf = window.requestAnimationFrame(step);
      } else {
        el._raf = 0;
        el.textContent = format(end);
      }
    }

    el._raf = window.requestAnimationFrame(step);
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        var el = entry.target;
        if (entry.intersectionRatio >= SHOW_AT - 0.01) {
          if (!el._on) {
            el._on = true;
            run(el);
          }
        } else if (!entry.isIntersecting) {
          reset(el);
        }
      });
    },
    { threshold: [0, SHOW_AT] }
  );

  els.forEach(function (el) {
    observer.observe(el);
  });

  // Pengguna menyalakan "kurangi gerakan" saat halaman terbuka: kembalikan semua ke harga akhir.
  function onReducedChange(e) {
    if (e.matches) {
      observer.disconnect();
      els.forEach(reset);
    }
  }
  if (reduced.addEventListener) {
    reduced.addEventListener('change', onReducedChange);
  } else if (reduced.addListener) {
    reduced.addListener(onReducedChange); // Safari lama
  }
})();

// ---------- Garis rute (Paket Wisata) ----------
// 1) Panjang tiap path maskernya dihitung (getTotalLength) dan dipasang sebagai --len,
//    supaya stroke-dashoffset tepat dari "tertutup" sampai "terbuka".
// 2) Kelas is-drawn DITAMBAH saat bagian rute masuk layar dan DILEPAS saat benar-benar
//    keluar, jadi garis tergambar lagi ketika scroll naik-turun.
(function () {
  'use strict';

  var routes = Array.prototype.slice.call(document.querySelectorAll('[data-route]'));
  if (!routes.length) return;

  routes.forEach(function (route) {
    Array.prototype.forEach.call(route.querySelectorAll('.bd-route-mask'), function (p) {
      try {
        if (p.getTotalLength) {
          p.style.setProperty('--len', String(Math.ceil(p.getTotalLength()) + 2));
        }
      } catch (e) {
        // Biarkan nilai bawaan di CSS
      }
    });
  });

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

  function showAll() {
    routes.forEach(function (r) {
      r.classList.add('is-drawn');
    });
  }

  if (reduced.matches || !('IntersectionObserver' in window)) {
    showAll();
    return;
  }

  // Bagian ini tinggi di HP, jadi dipicu saat bagian atasnya masuk 75% layar bagian atas,
  // bukan lewat persentase luas yang terlihat.
  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        entry.target.classList.toggle('is-drawn', entry.isIntersecting);
      });
    },
    { rootMargin: '0px 0px -25% 0px', threshold: 0 }
  );

  routes.forEach(function (r) {
    observer.observe(r);
  });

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
