@php
    // Nomor tampil, mis. 6281234567890 menjadi "+62 812-3456-7890". Tautan memakai nomor mentah.
    $nomor = config('banua.wa_nomor');
    $nomorTampil = '+'.substr($nomor, 0, 2).' '.substr($nomor, 2, 3).'-'.substr($nomor, 5, 4).'-'.substr($nomor, 9);
    $alamat = config('banua.alamat');
@endphp

<footer class="bd-footer">
    <section id="kontak" class="bd-section bd-section--teal" aria-labelledby="kontak-title">
        <div class="container">
            <div class="row gy-5 gx-lg-5 align-items-center">
                <div class="col-12 col-lg-5">
                    <h2 class="bd-section-title" id="kontak-title" data-anim="fade-up">Kontak Kami</h2>

                    <ul class="bd-contact" role="list">
                        {{-- Pin jatuh dan memantul sekali saat daftar terlihat --}}
                        <li data-anim="fade-up" style="--i: 1">
                            <span class="bd-contact-icon bd-pin" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </span>
                            <span>{{ $alamat }}</span>
                        </li>
                        <li data-anim="fade-up" style="--i: 2">
                            <span class="bd-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </span>
                            <span>WhatsApp: <a href="tel:+{{ $nomor }}">{{ $nomorTampil }}</a></span>
                        </li>
                        <li data-anim="fade-up" style="--i: 3">
                            <span class="bd-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 6v6l4 2" />
                                </svg>
                            </span>
                            <span>Jam operasional: {{ config('banua.jam_buka') }} WITA</span>
                        </li>
                    </ul>

                    <div data-anim="fade-up" style="--i: 4">
                        <a class="btn bd-btn-primary" href="{{ \App\Support\Wa::pesanUmum() }}" target="_blank"
                            rel="noopener">Chat WhatsApp</a>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    {{-- Peta memudar dan membesar dari 98% ke 100% --}}
                    <div class="bd-map" data-anim="scale-soft">
                        <iframe
                            title="Peta lokasi {{ config('banua.nama') }}"
                            src="https://www.google.com/maps?q={{ urlencode($alamat) }}&output=embed"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bd-footer-bar">
        <div class="container d-flex flex-column flex-md-row justify-content-md-between align-items-center gap-2">
            <span class="bd-foot-logo"><strong>Banua</strong>Drive</span>
            <small>&copy; {{ date('Y') }} {{ config('banua.nama') }}. Hak cipta dilindungi.</small>
        </div>
    </div>
</footer>
