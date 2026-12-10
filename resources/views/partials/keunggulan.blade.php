@include('partials.gelombang')

@php
    // Ikon garis 24x24. Tiap elemen <path> digambar bergantian saat kartu terlihat.
    // Kunci array = nama ikon di config('banua.keunggulan').
    $ikon = [
        'sparkle' => [
            'M11 3c.6 4.4 3.6 7.4 8 8-4.4.6-7.4 3.6-8 8-.6-4.4-3.6-7.4-8-8 4.4-.6 7.4-3.6 8-8z',
            'M19 3v4M17 5h4',
        ],
        'plane' => [
            'M12 2.5c.83 0 1.5.9 1.5 2V9l8 4.5v2l-8-2V18l2 1.5v2L12 20.5l-3.5 1v-2l2-1.5v-4.5l-8 2v-2L10.5 9V4.5c0-1.1.67-2 1.5-2z',
        ],
        'tag' => [
            'M3 4.5C3 3.7 3.7 3 4.5 3H12l8.6 8.6a2 2 0 0 1 0 2.8l-6.2 6.2a2 2 0 0 1-2.8 0L3 12V4.5z',
            'M8.5 7.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z',
        ],
        'lifebuoy' => [
            'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z',
            'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
            'M5.64 5.64l3.53 3.53',
            'M14.83 14.83l3.53 3.53',
            'M18.36 5.64l-3.53 3.53',
            'M9.17 14.83l-3.53 3.53',
        ],
    ];
@endphp

<section id="keunggulan" class="bd-section bd-section--soft" aria-labelledby="keunggulan-title">
    <div class="container">
        <h2 class="bd-section-title text-center" id="keunggulan-title" data-anim="fade-up">Kenapa Memilih Banua Drive</h2>

        <div class="row g-4">
            @foreach (config('banua.keunggulan') as $i => $k)
                {{-- data-anim ada di kolom (naik bergantian lewat --i); hover ada di kartu di dalamnya --}}
                <div class="col-12 col-md-6 col-lg-3" data-anim="fade-up" style="--i: {{ $i }}">
                    <article class="card bd-card bd-feature h-100">
                        <div class="card-body">
                            <span class="bd-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="24" height="24" fill="none"
                                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round" focusable="false">
                                    @foreach ($ikon[$k['ikon']] as $p => $d)
                                        <path d="{{ $d }}" pathLength="1" style="--p: {{ $p }}" />
                                    @endforeach
                                </svg>
                            </span>
                            <h3 class="bd-feature-title">{{ $k['judul'] }}</h3>
                            <p class="bd-feature-text">{{ $k['teks'] }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
