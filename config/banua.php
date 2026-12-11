<?php

/*
|--------------------------------------------------------------------------
| Data Banua Drive
|--------------------------------------------------------------------------
| Semua teks yang bisa diganti ada di sini. Semua data fiktif (lihat PRD
| bagian 8). Blade membaca lewat config('banua.*').
*/

return [

    'nama' => 'Banua Drive',

    'slogan' => 'Sewa Mobil di Kota Seribu Sungai',

    // Dipakai di meta description dan pratinjau saat dibagikan (usahakan di bawah 160 karakter)
    'deskripsi' => 'Sewa mobil lepas kunci atau dengan driver di Banjarmasin dan Banjarbaru. Lihat armada, harga, dan syarat sewa, lalu pesan lewat WhatsApp.',

    // Format internasional tanpa tanda + (dipakai di https://wa.me/<nomor>)
    'wa_nomor' => '6281256758467',

    'jam_buka' => '07.00-21.00',

    'alamat' => 'Jl. A. Yani Km. 5, Banjarmasin Timur, Kota Banjarmasin, Kalimantan Selatan',

    // Harga per 24 jam, bahan bakar ditanggung penyewa.
    'armada' => [
        [
            'slug' => 'brio',
            'nama' => 'Honda Brio',
            'transmisi' => 'Manual / Matic',
            'kursi' => 5,
            'bbm' => 'Bensin',
            'harga_lepas_kunci' => 300000,
            'harga_driver' => 500000,
            'gambar' => 'images/cars/brio.webp',
        ],
        [
            'slug' => 'avanza',
            'nama' => 'Toyota Avanza',
            'transmisi' => 'Manual',
            'kursi' => 7,
            'bbm' => 'Bensin',
            'harga_lepas_kunci' => 350000,
            'harga_driver' => 550000,
            'gambar' => 'images/cars/avanza.webp',
        ],
        [
            'slug' => 'veloz',
            'nama' => 'Toyota Veloz',
            'transmisi' => 'Matic',
            'kursi' => 7,
            'bbm' => 'Bensin',
            'harga_lepas_kunci' => 450000,
            'harga_driver' => 650000,
            'gambar' => 'images/cars/veloz.webp',
        ],
        [
            'slug' => 'innova-reborn',
            'nama' => 'Toyota Innova Reborn',
            'transmisi' => 'Matic',
            'kursi' => 7,
            'bbm' => 'Diesel',
            'harga_lepas_kunci' => 650000,
            'harga_driver' => 900000,
            'gambar' => 'images/cars/innova-reborn.webp',
        ],
        [
            'slug' => 'fortuner',
            'nama' => 'Toyota Fortuner',
            'transmisi' => 'Matic',
            'kursi' => 7,
            'bbm' => 'Diesel',
            'harga_lepas_kunci' => 900000,
            'harga_driver' => 1200000,
            'gambar' => 'images/cars/fortuner.webp',
        ],
        [
            'slug' => 'hiace',
            'nama' => 'Toyota Hiace',
            'transmisi' => 'Manual',
            'kursi' => 15,
            'bbm' => 'Diesel',
            'harga_lepas_kunci' => 1100000,
            'harga_driver' => 1500000,
            'gambar' => 'images/cars/hiace.webp',
        ],
    ],

    // Tanpa harga paket di demo.
    'wisata' => [
        [
            'slug' => 'pasar-terapung',
            'judul' => 'Susur Sungai & Pasar Terapung Lok Baintan',
            'keterangan' => 'Paket fullday city tour menyusuri sungai sampai ke pasar terapung.',
            'gambar' => 'images/wisata/pasar-terapung.webp',
        ],
        [
            'slug' => 'martapura',
            'judul' => 'Wisata Kiram Park, Karang Intan',
            'keterangan' => 'Santai di taman perbukitan Desa Kiram: gazebo kayu, kolam kecil, dan pemandangan pegunungan.',
            'gambar' => 'images/wisata/martapura.webp',
        ],
        [
            'slug' => 'loksado',
            'judul' => 'Trip Alam Loksado & Bukit Matang Kaladan',
            'keterangan' => 'Rekomendasi armada SUV/4x4 untuk jalur pegunungan dan alam terbuka.',
            'gambar' => 'images/wisata/loksado.webp',
        ],
    ],

    'syarat' => [
        'KTP asli penyewa',
        'SIM A asli (untuk sewa lepas kunci)',
        'Jaminan KTP kedua atau sepeda motor',
        'Deposit sesuai jenis mobil',
        'Bahan bakar dikembalikan sama seperti saat diambil',
    ],

    // 'ikon' adalah nama ikon SVG yang digambar di partial keunggulan (langkah 6).
    'keunggulan' => [
        [
            'judul' => 'Unit Bersih & Wangi',
            'teks' => 'Disterilkan sebelum serah terima.',
            'ikon' => 'sparkle',
        ],
        [
            'judul' => 'Antar-Jemput Bandara Gratis',
            'teks' => 'Unit siap menunggu di Bandara Syamsudin Noor.',
            'ikon' => 'plane',
        ],
        [
            'judul' => 'Harga Transparan',
            'teks' => 'Tarif jelas di awal, tanpa biaya tersembunyi.',
            'ikon' => 'tag',
        ],
        [
            'judul' => 'Layanan Darurat 24/7',
            'teks' => 'Bantuan teknis di rute Kalimantan Selatan.',
            'ikon' => 'lifebuoy',
        ],
    ],

];
