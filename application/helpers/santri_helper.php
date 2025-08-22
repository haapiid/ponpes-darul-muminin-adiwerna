<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function get_pendidikan_label($kode)
{
    $labels = [
        'sd' => 'SD / MI',
        'smp' => 'SMP / MTs',
        'sma' => 'SMA / MA',
        'd3' => 'Diploma',
        's1' => 'Sarjana (S1)',
        's2' => 'Magister (S2)',
        'lainnya' => 'Lainnya',
    ];

    return isset($labels[$kode]) ? $labels[$kode] : 'Tidak diketahui';
}

function konversi_nilai($huruf) {
    switch (strtoupper($huruf)) {
        case 'A': return 90;
        case 'B': return 80;
        case 'C': return 70;
        default: return 0;
    }
}

function semester_aktif() {
    $bulan = date('n');
    return ($bulan >= 1 && $bulan <= 6) ? 2 : 1;
}

