<?php

namespace App\Support;

/**
 * Pembuat tautan WhatsApp. Nomor diambil dari config('banua.wa_nomor'),
 * jadi cukup diganti di satu tempat.
 */
class Wa
{
    /** https://wa.me/{nomor}?text={pesan} dengan pesan di-rawurlencode. */
    public static function link(string $pesan): string
    {
        return 'https://wa.me/'.config('banua.wa_nomor').'?text='.rawurlencode($pesan);
    }

    /** Navbar, hero, tombol melayang, kontak. */
    public static function pesanUmum(): string
    {
        return self::link('Halo '.config('banua.nama').', saya mau tanya sewa mobil.');
    }

    /** Kartu armada. */
    public static function pesanMobil(string $nama): string
    {
        return self::link('Halo '.config('banua.nama').', saya mau tanya sewa '.$nama.'. Apakah tersedia?');
    }

    /** Kartu paket wisata. */
    public static function pesanWisata(string $judul): string
    {
        return self::link('Halo '.config('banua.nama').', saya mau tanya '.$judul.'.');
    }
}
