@php
    $menu = [
        'beranda' => 'Beranda',
        'armada' => 'Armada',
        'wisata' => 'Paket Wisata',
        'syarat' => 'Syarat Sewa',
        'kontak' => 'Kontak',
    ];
@endphp

<nav class="navbar navbar-expand-lg bd-navbar" id="bd-navbar" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand bd-logo" href="#beranda" aria-label="{{ config('banua.nama') }}, ke beranda">
            <span class="bd-logo-banua">Banua</span><span class="bd-logo-drive">Drive</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#bd-menu"
                aria-controls="bd-menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <div class="collapse navbar-collapse" id="bd-menu">
            <div class="bd-menu-panel d-lg-flex align-items-lg-center ms-lg-auto">
                <ul class="navbar-nav">
                    @foreach ($menu as $id => $label)
                        <li class="nav-item">
                            <a class="nav-link" href="#{{ $id }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>

                <a class="btn bd-btn-primary ms-lg-3" href="{{ \App\Support\Wa::pesanUmum() }}"
                   target="_blank" rel="noopener">Booking Cepat</a>
            </div>
        </div>
    </div>
</nav>
