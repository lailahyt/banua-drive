{{-- Pembatas gelombang (sungai). Dipasang di bagian atas section di bawahnya.
     $ke = warna section di bawah pembatas: 'soft' (default, --bg-soft) atau 'putih'.
     Dua jalur gelombang berlawanan arah. Panjang SVG 7680 px = 16 periode (tiap periode 480 px).
     Satu putaran 12 detik menggeser tepat satu periode, jadi pelan dan tanpa patahan.
     Hanya transform yang dianimasikan. --}}
@php
    $ke = $ke ?? 'soft';
@endphp
<div class="bd-wave bd-wave--ke-{{ $ke }}" aria-hidden="true">
    <svg class="bd-wave-track" width="7680" height="60" viewBox="0 0 7680 60" preserveAspectRatio="none"
        focusable="false">
        <path class="bd-wave-line"
            d="M0 30 Q120 4 240 30 T480 30 T720 30 T960 30 T1200 30 T1440 30 T1680 30 T1920 30 T2160 30 T2400 30 T2640 30 T2880 30 T3120 30 T3360 30 T3600 30 T3840 30 T4080 30 T4320 30 T4560 30 T4800 30 T5040 30 T5280 30 T5520 30 T5760 30 T6000 30 T6240 30 T6480 30 T6720 30 T6960 30 T7200 30 T7440 30 T7680 30" />
    </svg>
    <svg class="bd-wave-track bd-wave-track--balik" width="7680" height="60" viewBox="0 0 7680 60"
        preserveAspectRatio="none" focusable="false">
        <path class="bd-wave-line bd-wave-line--2"
            d="M-120 36 Q0 10 120 36 T360 36 T600 36 T840 36 T1080 36 T1320 36 T1560 36 T1800 36 T2040 36 T2280 36 T2520 36 T2760 36 T3000 36 T3240 36 T3480 36 T3720 36 T3960 36 T4200 36 T4440 36 T4680 36 T4920 36 T5160 36 T5400 36 T5640 36 T5880 36 T6120 36 T6360 36 T6600 36 T6840 36 T7080 36 T7320 36 T7560 36 T7800 36" />
    </svg>
</div>
