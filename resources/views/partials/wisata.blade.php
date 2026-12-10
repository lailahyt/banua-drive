@include('partials.gelombang')

<section id="wisata" class="bd-section bd-section--soft" aria-labelledby="wisata-title">
    <div class="container">
        <h2 class="bd-section-title text-center" id="wisata-title" data-anim="fade-up">Mau Kemana Hari Ini?</h2>

        {{-- Garis rute. Desktop: garis putus-putus melengkung di atas kartu dengan satu titik amber di atas
             tiap kartu (titik di SVG untuk 3 paket sesuai config). HP dan tablet: garis vertikal di sisi kiri
             dengan pin amber di tiap kartu (dibuat dengan CSS). Tergambar saat bagian ini terlihat dan
             tergambar lagi bila kembali ke atas (landing.js: [data-route]). --}}
        <div class="bd-route" data-route>
            <svg class="bd-route-map" viewBox="0 0 1000 90" aria-hidden="true" focusable="false">
                <defs>
                    <mask id="bd-route-mask" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="90">
                        <path class="bd-route-mask" fill="none" stroke="#fff" stroke-width="16" stroke-linecap="round"
                            d="M167 45 C 260 5, 380 85, 500 45 S 740 85, 833 45" />
                    </mask>
                </defs>
                <path class="bd-route-dash" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-dasharray="1 11" mask="url(#bd-route-mask)"
                    d="M167 45 C 260 5, 380 85, 500 45 S 740 85, 833 45" />
                <circle class="bd-route-dot" cx="167" cy="45" r="10" style="--d: 150ms" />
                <circle class="bd-route-dot" cx="500" cy="45" r="10" style="--d: 850ms" />
                <circle class="bd-route-dot" cx="833" cy="45" r="10" style="--d: 1550ms" />
            </svg>

            <div class="row g-4">
                @foreach (config('banua.wisata') as $i => $w)
                    <div class="col-12 col-lg-4" data-anim="fade-up" style="--i: {{ $i }}">
                        <div class="bd-route-item h-100">
                            <span class="bd-route-pin" aria-hidden="true" style="--d: {{ $i * 500 }}ms"></span>

                            <article class="card bd-card bd-trip h-100">
                                {{-- Tirai terbuka dari kiri ke kanan, bergantian. Zoom hover ada di gambar. --}}
                                <div class="bd-trip-media ratio ratio-4x3" data-anim="clip-reveal" style="--i: {{ $i }}">
                                    <img class="bd-trip-img" src="{{ asset($w['gambar']) }}" alt="{{ $w['judul'] }}"
                                        width="800" height="600" loading="lazy">
                                </div>

                                <div class="card-body bd-trip-body d-flex flex-column">
                                    <h3 class="bd-trip-title">{{ $w['judul'] }}</h3>
                                    <p class="bd-trip-text">{{ $w['keterangan'] }}</p>
                                    <a class="btn bd-btn-outline w-100 mt-auto"
                                        href="{{ \App\Support\Wa::pesanWisata($w['judul']) }}" target="_blank" rel="noopener">
                                        Tanya paket ini
                                    </a>
                                </div>
                            </article>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
