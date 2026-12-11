@include('partials.gelombang', ['ke' => 'putih'])

<section id="syarat" class="bd-section" aria-labelledby="syarat-title">
    <div class="container">
        <div class="row gy-5 gx-lg-5 align-items-center">
            <div class="col-12 col-lg-6">
                <h2 class="bd-section-title" id="syarat-title" data-anim="fade-up">Syarat Sewa</h2>
                <p class="bd-syarat-intro" data-anim="fade-up" style="--i: 1">
                    Siapkan dokumen dan jaminan berikut saat mengambil mobil, supaya serah terima berjalan cepat.
                </p>
            </div>

            <div class="col-12 col-lg-6">
                {{-- Tiap syarat masuk dari kiri bergantian (--i), lalu centangnya tergambar (stroke-dashoffset) --}}
                <ul class="bd-syarat-list" role="list">
                    @foreach (config('banua.syarat') as $i => $syarat)
                        <li class="bd-syarat-item" data-anim="fade-left" style="--i: {{ $i }}">
                            <span class="bd-check" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                                    stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                    <path d="M5 12.5l4.5 4.5L19 7.5" pathLength="1" />
                                </svg>
                            </span>
                            <span>{{ $syarat }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
