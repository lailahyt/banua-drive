<section id="armada" class="bd-section" aria-labelledby="armada-title">
    <div class="container">
        <h2 class="bd-section-title text-center" id="armada-title" data-anim="fade-up">Armada Populer</h2>

        <div class="row g-4">
            @foreach (config('banua.armada') as $i => $m)
                {{-- Kolom naik bergantian per baris (--i dari 0 sampai 2). Mobil di dalamnya meluncur
                     dari kiri satu langkah setelah kartunya. Hover dipasang di gambar di dalam
                     pembungkus, supaya transform hover tidak bentrok dengan transform animasi masuk. --}}
                <div class="col-12 col-md-6 col-lg-4" data-anim="fade-up" style="--i: {{ $i % 3 }}">
                    <article class="card bd-card bd-car h-100">
                        <div class="bd-car-media">
                            <span class="bd-car-slide" data-anim="fade-left" style="--i: {{ ($i % 3) + 1 }}">
                                <img class="bd-car-img" src="{{ asset($m['gambar']) }}" alt="{{ $m['nama'] }}"
                                    width="800" height="600" loading="lazy">
                            </span>
                        </div>

                        <div class="card-body bd-car-body d-flex flex-column">
                            <h3 class="bd-car-name">{{ $m['nama'] }}</h3>

                            <div class="bd-car-specs">
                                <span class="badge rounded-pill bd-chip">{{ $m['transmisi'] }}</span>
                                <span class="badge rounded-pill bd-chip">{{ $m['kursi'] }} kursi</span>
                                <span class="badge rounded-pill bd-chip">{{ $m['bbm'] }}</span>
                            </div>

                            {{-- Pembaca layar membaca harga akhir; angka yang berhitung disembunyikan dari mereka.
                                 Isi awal sudah harga akhir, jadi tetap benar bila JavaScript mati. --}}
                            <p class="bd-price mb-0">
                                <span class="visually-hidden">Harga lepas kunci Rp{{ number_format($m['harga_lepas_kunci'], 0, ',', '.') }} per hari</span>
                                <span aria-hidden="true">
                                    <span class="bd-price-label">Lepas kunci</span>
                                    <span class="bd-price-value" data-count="{{ $m['harga_lepas_kunci'] }}">Rp{{ number_format($m['harga_lepas_kunci'], 0, ',', '.') }}</span>
                                    <span class="bd-price-unit">/ hari</span>
                                </span>
                            </p>
                            <p class="bd-price-driver">Dengan driver Rp{{ number_format($m['harga_driver'], 0, ',', '.') }} / hari</p>

                            <a class="btn bd-btn-primary w-100 mt-auto"
                                href="{{ \App\Support\Wa::pesanMobil($m['nama']) }}" target="_blank" rel="noopener">
                                Detail &amp; Sewa
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
