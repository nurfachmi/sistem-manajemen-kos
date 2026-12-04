<?php

namespace App\Controllers;

use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $rows = $db->table('kamar')
            ->select('status, COUNT(*) AS jml')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $stat = ['total' => 0, 'terisi' => 0, 'kosong' => 0, 'maintenance' => 0];
        foreach ($rows as $row) {
            $stat[$row['status']] = (int) $row['jml'];
            $stat['total'] += (int) $row['jml'];
        }

        $tunggakan = $db->table('v_tunggakan')
            ->where('umur_hari >', 7)
            ->orderBy('umur_hari', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $sisaRow   = $db->table('v_tunggakan')->selectSum('sisa')->get()->getRowArray();
        $totalSisa = (float) ($sisaRow['sisa'] ?? 0);

        $pendapatanRow = $db->query(
            "SELECT COALESCE(SUM(nominal), 0) AS total
               FROM pembayaran
              WHERE DATE_FORMAT(tgl_bayar, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')"
        )->getRowArray();
        $pendapatan = (float) ($pendapatanRow['total'] ?? 0);

        $okupansi = $db->table('v_okupansi_gedung')
            ->orderBy('id_bangunan')
            ->get()
            ->getResultArray();

        $kontrakAktif = $db->table('kontrak')->where('status', 'aktif')->countAllResults();

        return $this->render('dashboard/index', [
            'active'       => 'dashboard',
            'stat'         => $stat,
            'tunggakan'    => $tunggakan,
            'totalSisa'    => $totalSisa,
            'pendapatan'   => $pendapatan,
            'okupansi'     => $okupansi,
            'kontrakAktif' => $kontrakAktif,
        ], 'Dashboard');
    }
}
