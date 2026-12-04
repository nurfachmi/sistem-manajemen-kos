<?php

namespace App\Controllers;

use Config\Database;

class Laporan extends BaseController
{
    public function index()
    {
        $db    = Database::connect();
        $bulan = (string) $this->request->getGet('bulan');

        $okupansi = $db->table('v_okupansi_gedung')->orderBy('id_bangunan')->get()->getResultArray();

        $tunggakan = $db->table('v_tunggakan')
            ->orderBy('umur_hari', 'DESC')
            ->get()
            ->getResultArray();

        $builder = $db->table('v_pendapatan_bulanan');
        if ($bulan !== '') {
            $builder->where('bulan', $bulan);
        }
        $pendapatan = $builder->orderBy('bulan', 'DESC')->orderBy('nama_gedung')->get()->getResultArray();

        $bulanRows = $db->table('v_pendapatan_bulanan')
            ->select('bulan')
            ->distinct()
            ->orderBy('bulan', 'DESC')
            ->get()
            ->getResultArray();

        return $this->render('laporan/index', [
            'active'       => 'laporan',
            'okupansi'     => $okupansi,
            'tunggakan'    => $tunggakan,
            'pendapatan'   => $pendapatan,
            'bulanList'    => array_column($bulanRows, 'bulan'),
            'filterBulan'  => $bulan,
            'totalSisa'    => array_sum(array_column($tunggakan, 'sisa')),
            'totalPendapatan' => array_sum(array_column($pendapatan, 'pendapatan')),
        ], 'Laporan');
    }
}
