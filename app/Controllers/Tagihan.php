<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\TagihanModel;
use Config\Database;

class Tagihan extends BaseController
{
    public function index()
    {
        $db      = Database::connect();
        $periode = (string) $this->request->getGet('periode');
        $status  = (string) $this->request->getGet('status');

        $sql = "SELECT t.*, p.nama AS penyewa, b.nama_gedung, k.nomor AS kamar,
                       (SELECT COALESCE(SUM(py.nominal), 0)
                          FROM pembayaran py
                         WHERE py.id_tagihan = t.id_tagihan) AS dibayar
                  FROM tagihan t
                  JOIN kontrak c  ON c.id_kontrak = t.id_kontrak
                  JOIN penyewa p  ON p.id_penyewa = c.id_penyewa
                  JOIN kamar k    ON k.id_kamar = c.id_kamar
                  JOIN bangunan b ON b.id_bangunan = k.id_bangunan";

        $where = [];
        $binds = [];
        if ($periode !== '') {
            $where[] = 't.periode = ?';
            $binds[] = $periode;
        }
        if ($status !== '') {
            $where[] = 't.status = ?';
            $binds[] = $status;
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY t.periode DESC, b.nama_gedung, k.nomor';

        $periodeList = $db->table('tagihan')
            ->select('periode')
            ->distinct()
            ->orderBy('periode', 'DESC')
            ->get()
            ->getResultArray();

        return $this->render('tagihan/index', [
            'active'      => 'tagihan',
            'rows'        => $db->query($sql, $binds)->getResultArray(),
            'periodeList' => array_column($periodeList, 'periode'),
            'filter'      => ['periode' => $periode, 'status' => $status],
        ], 'Tagihan');
    }

    public function generateForm()
    {
        $db = Database::connect();

        $aktif = $db->table('kontrak c')
            ->select('c.id_kontrak, p.nama AS penyewa, k.nomor AS kamar, b.nama_gedung, k.tarif_sewa')
            ->join('penyewa p', 'p.id_penyewa = c.id_penyewa')
            ->join('kamar k', 'k.id_kamar = c.id_kamar')
            ->join('bangunan b', 'b.id_bangunan = k.id_bangunan')
            ->where('c.status', 'aktif')
            ->orderBy('b.nama_gedung')
            ->orderBy('k.nomor')
            ->get()
            ->getResultArray();

        return $this->render('tagihan/generate', [
            'active'     => 'tagihan',
            'periode'    => date('Y-m'),
            'kontrakAktif' => $aktif,
        ], 'Buat Tagihan');
    }

    public function generate()
    {
        $periode = (string) $this->request->getPost('periode');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            return redirect()->back()->with('error', 'Periode harus berformat YYYY-MM.');
        }

        $db      = Database::connect();
        $kontrak = $db->table('kontrak c')
            ->select('c.id_kontrak, k.id_kamar, k.tarif_sewa, k.tipe')
            ->join('kamar k', 'k.id_kamar = c.id_kamar')
            ->where('c.status', 'aktif')
            ->get()
            ->getResultArray();

        $due     = $periode . '-05';
        $created = 0;

        $db->transBegin();

        try {
            foreach ($kontrak as $k) {
                $sudahAda = $db->table('tagihan')
                    ->where('id_kontrak', $k['id_kontrak'])
                    ->where('periode', $periode)
                    ->countAllResults();

                if ($sudahAda > 0) {
                    continue;
                }

                $db->table('tagihan')->insert([
                    'id_kontrak'  => $k['id_kontrak'],
                    'periode'     => $periode,
                    'jatuh_tempo' => $due,
                    'total'       => 0,
                    'status'      => 'belum_bayar',
                ]);
                $idTagihan = $db->insertID();

                $listrik = $k['tipe'] === 'AC' ? 80000 : 40000;
                $air     = $k['tipe'] === 'AC' ? 40000 : 30000;

                $db->table('komponen_tagihan')->insertBatch([
                    ['id_tagihan' => $idTagihan, 'jenis' => 'sewa', 'nominal' => $k['tarif_sewa'], 'keterangan' => 'Sewa bulanan'],
                    ['id_tagihan' => $idTagihan, 'jenis' => 'listrik', 'nominal' => $listrik, 'keterangan' => 'Listrik (flat per kamar)'],
                    ['id_tagihan' => $idTagihan, 'jenis' => 'air', 'nominal' => $air, 'keterangan' => 'Air (flat per kamar)'],
                ]);

                $created++;
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Gagal membuat tagihan: ' . $e->getMessage());
        }

        return redirect()->to('/tagihan?periode=' . $periode)
            ->with('success', $created . ' tagihan dibuat untuk periode ' . $periode . '.');
    }

    public function detail(int $id)
    {
        $db  = Database::connect();
        $row = $db->table('tagihan t')
            ->select('t.*, c.id_kontrak, c.tgl_mulai, c.tgl_selesai, p.nama AS penyewa, p.no_hp,
                      k.nomor AS kamar, k.tipe, b.nama_gedung, l.nama_lokasi')
            ->join('kontrak c', 'c.id_kontrak = t.id_kontrak')
            ->join('penyewa p', 'p.id_penyewa = c.id_penyewa')
            ->join('kamar k', 'k.id_kamar = c.id_kamar')
            ->join('bangunan b', 'b.id_bangunan = k.id_bangunan')
            ->join('lokasi l', 'l.id_lokasi = b.id_lokasi')
            ->where('t.id_tagihan', $id)
            ->get()
            ->getRowArray();

        if (! $row) {
            return redirect()->to('/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        $komponen   = $db->table('komponen_tagihan')->where('id_tagihan', $id)->orderBy('id_komponen')->get()->getResultArray();
        $pembayaran = $db->table('pembayaran')->where('id_tagihan', $id)->orderBy('tgl_bayar')->get()->getResultArray();
        $dibayar    = array_sum(array_column($pembayaran, 'nominal'));

        return $this->render('tagihan/detail', [
            'active'     => 'tagihan',
            'row'        => $row,
            'komponen'   => $komponen,
            'pembayaran' => $pembayaran,
            'dibayar'    => (float) $dibayar,
            'sisa'       => max(0, (float) $row['total'] - (float) $dibayar),
        ], 'Detail Tagihan');
    }

    public function bayar(int $id)
    {
        $db  = Database::connect();
        $row = $db->table('tagihan')->where('id_tagihan', $id)->get()->getRowArray();
        if (! $row) {
            return redirect()->to('/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        $rules = [
            'nominal'   => 'required|numeric|greater_than[0]',
            'tgl_bayar' => 'required|valid_date',
            'metode'    => 'required|in_list[tunai,transfer,qris]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dibayar = (float) $db->table('pembayaran')->selectSum('nominal')->where('id_tagihan', $id)->get()->getRowArray()['nominal'];
        $sisa    = max(0, (float) $row['total'] - $dibayar);
        $nominal = (float) $this->request->getPost('nominal');

        if ($nominal > $sisa + 0.001) {
            return redirect()->back()->withInput()->with('error', 'Nominal melebihi sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ').');
        }

        (new PembayaranModel())->insert([
            'id_tagihan' => $id,
            'tgl_bayar'  => $this->request->getPost('tgl_bayar'),
            'nominal'    => $nominal,
            'metode'     => $this->request->getPost('metode'),
            'bukti'      => $this->request->getPost('bukti'),
        ]);

        return redirect()->to('/tagihan/' . $id)->with('success', 'Pembayaran berhasil dicatat.');
    }
}
