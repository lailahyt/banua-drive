<section id="beranda" class="bd-hero" aria-labelledby="hero-title">
    {{-- Lapisan, dari belakang ke depan: latar putih (section) > BANUA samar > blok teal > mobil + bayangan > teks --}}
    <span class="bd-hero-word" aria-hidden="true">BANUA</span>

    <div class="bd-hero-stage">
        <div class="bd-hero-block" aria-hidden="true"></div>

        <div class="bd-hero-car">
            <span class="bd-hero-shadow" aria-hidden="true"></span>
            <img src="{{ asset('images/hero-car.png') }}"
                 alt="Mobil rental {{ config('banua.nama') }} tampak depan serong"
                 width="2000" height="900" fetchpriority="high" decoding="async">
        </div>
    </div>

    <div class="bd-hero-inner">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 bd-hero-copy">
                    {{-- <span class="badge rounded-pill bd-chip bd-hero-badge">
                        Melayani Area Banjarmasin, Banjarbaru &amp; Bandara Syamsudin Noor
                    </span> --}}

                    <h1 class="bd-hero-title" id="hero-title">
                        Jelajahi Keindahan Banua dengan Armada Terbaik &amp; Terawat.
                    </h1>

                    <p class="bd-hero-sub">
                        Solusi sewa mobil lepas kunci atau dengan driver profesional. Proses cepat tanpa ribet,
                        siap menemani perjalanan bisnis maupun liburan keluarga Anda.
                    </p>

                    <div class="d-flex flex-wrap gap-3 bd-hero-actions">
                        <a class="btn bd-btn-primary" href="{{ \App\Support\Wa::pesanUmum() }}"
                           target="_blank" rel="noopener">Chat WhatsApp</a>
                        <a class="btn bd-btn-outline" href="#armada">Lihat Armada</a>
                    </div>

                    <p class="bd-hero-info">Lepas Kunci | Dengan Driver</p>
                </div>
            </div>
        </div>
    </div>
</section>
