@php
    // Judul dipecah per kata supaya tiap kata bisa naik bergantian tanpa mengubah
    // letak baris (baris pecah berbeda di tiap lebar layar).
    $judul = ['Jelajahi', 'Keindahan', 'Banua', 'dengan', 'Armada', 'Terbaik', '&', 'Terawat.'];
@endphp
<section id="beranda" class="bd-hero" aria-labelledby="hero-title">
    {{-- Lapisan, dari belakang ke depan: latar putih (section) > BANUA samar > blok teal > mobil + bayangan > teks --}}
    <span class="bd-hero-word" aria-hidden="true">BANUA</span>

    <div class="bd-hero-stage">
        <div class="bd-hero-block" aria-hidden="true"></div>

        {{-- Tiga pembungkus agar tiap gerakan memakai transform sendiri tanpa saling menimpa:
             .bd-hero-car (paralaks scroll) > -slide (masuk dari kanan) > -body (melambung, naik-turun) --}}
        <div class="bd-hero-car">
            <div class="bd-hero-car-slide">
                <span class="bd-hero-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <span class="bd-hero-shadow" aria-hidden="true"></span>
                <div class="bd-hero-car-body">
                    <img src="{{ asset('images/hero-car.webp') }}"
                        alt="Mobil rental {{ config('banua.nama') }} tampak depan serong" width="1344" height="756"
                        fetchpriority="high" decoding="async">
                </div>
            </div>
        </div>
    </div>

    <div class="bd-hero-inner">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 bd-hero-copy">
                    {{-- <span class="badge rounded-pill bd-chip bd-hero-badge">
                        Melayani Area Banjarmasin, Banjarbaru &amp; Bandara Syamsudin Noor
                    </span> --}}

                    <h1 class="bd-hero-title" id="hero-title">
                        @foreach ($judul as $i => $kata)
                            <span class="bd-word" style="--w: {{ $i }}">{{ $kata }}</span>
                        @endforeach
                    </h1>

                    <p class="bd-hero-sub">
                        Solusi sewa mobil lepas kunci atau dengan driver profesional. Proses cepat tanpa ribet,
                        siap menemani perjalanan bisnis maupun liburan keluarga Anda.
                    </p>

                    <div class="d-flex flex-wrap gap-3 bd-hero-actions">
                        <a class="btn bd-btn-primary" href="{{ \App\Support\Wa::pesanUmum() }}" target="_blank"
                            rel="noopener">Chat WhatsApp</a>
                        <a class="btn bd-btn-outline" href="#armada">Lihat Armada</a>
                    </div>

                    <p class="bd-hero-info">Lepas Kunci | Dengan Driver</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    /* Urutan masuk dimulai setelah gambar mobil siap (paling lama 1,2 detik),
       supaya mobil tidak muncul tiba-tiba di jaringan lambat. Sengaja inline:
       tidak boleh menunggu CDN Bootstrap. */
    (function() {
        var hero = document.getElementById('beranda');
        var img = hero.querySelector('.bd-hero-car img');
        var done = false;

        function go() {
            if (!done) {
                done = true;
                hero.classList.add('is-ready');
            }
        }
        if (img.complete) {
            go();
            return;
        }
        img.addEventListener('load', go);
        img.addEventListener('error', go);
        setTimeout(go, 1200);
    })();
</script>
