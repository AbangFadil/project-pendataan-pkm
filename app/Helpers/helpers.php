<?php

if (!function_exists('tanggalIndonesia')) {
    function tanggalIndonesia($tanggal)
    {
        if ($tanggal == null) {
            return '-';
        }

        $bulan = array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        );

        $tgl = strtotime($tanggal);
        $day = date('d', $tgl);
        $bl = date('m', $tgl);
        $th = date('Y', $tgl);

        return $day . ' ' . $bulan[(int)$bl] . ' ' . $th;
    }
}
