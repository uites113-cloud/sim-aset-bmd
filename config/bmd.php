<?php

return [
    'instansi' => env('BMD_INSTANSI', 'Badan Pelayanan Pajak Daerah (BPPD) Kabupaten Sidoarjo'),

    // Golongan Peralatan dan Mesin (kode 1.3.2.XX) - Permendagri 108/2016
    'kategori' => [
        '01' => 'Alat Besar',
        '02' => 'Alat Angkutan',
        '03' => 'Alat Bengkel dan Alat Ukur',
        '04' => 'Alat Pertanian',
        '05' => 'Alat Kantor dan Rumah Tangga',
        '06' => 'Alat Studio, Komunikasi dan Pemancar',
        '07' => 'Alat Kedokteran dan Kesehatan',
        '08' => 'Alat Laboratorium',
        '09' => 'Alat Persenjataan',
        '10' => 'Komputer',
        '11' => 'Alat Eksplorasi',
        '12' => 'Alat Pengeboran',
        '13' => 'Alat Produksi, Pengolahan dan Pemurnian',
        '14' => 'Alat Bantu Eksplorasi',
        '15' => 'Alat Keselamatan Kerja',
        '16' => 'Alat Peraga',
        '17' => 'Peralatan Proses/Produksi',
        '18' => 'Rambu-Rambu',
        '19' => 'Peralatan Olahraga',
    ],

    'kondisi' => ['B' => 'Baik', 'RR' => 'Rusak Ringan', 'RB' => 'Rusak Berat'],

    'status_inventarisasi' => [
        'ada'             => 'Ada',
        'ganti_pengguna'  => 'Ada - Ganti Pengguna',
        'berlebih'        => 'Barang Berlebih',
        'belum_ditemukan' => 'Belum Ditemukan',
        'tidak_ada'       => 'Tidak Ada / Hilang',
    ],
];
