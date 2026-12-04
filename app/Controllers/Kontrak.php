<?php

namespace App\Controllers;

use App\Models\KontrakModel;
use App\Models\KamarModel;
use App\Models\PenyewaModel;
use Config\Database;

class Kontrak extends BaseController
{
    public function index()
    {
        $rows = Database::connect()->table('kontrak c')
            ->select('c.*, p.nama AS penyewa, k.nomor AS kamar, b.nama_gedung')
            ->join('penyewa p', 'p.id_penyewa = c.id_penyewa')
            ->join('kamar k', 'k.id_kamar = c.id_kamar')
            ->join('bangunan b', 'b.id_bangunan = k.id_bangunan')
            ->orderBy('c.status', 'ASC')
            ->orderBy('c.id_kontrak', 'DESC')
            ->get()
            ->getResultArray();

        return $this->render('kontrak/index', [
            'active' => 'kontrak',
            'rows'   => $rows,
        ], 'Kontrak');
    }

    public function create()
    {
        $db = Database::connect();

        return $this->render('kontrak/form', [
            'active'    => 'kontrak',
            'row'       => null,
            'penyewa'   => (new PenyewaModel())->orderBy('nama')->findAll(),
            'kamarList' => $db->table('kamar k')
                ->select('k.id_kamar, k.nomor, k.tarif_sewa, b.nama_gedung')
                ->join('bangunan b', 'b.id_bangunan = k.id_bangunan')
                ->where('k.status', 'kosong')
                ->orderBy('b.nama_gedung')
                ->orderBy('k.nomor')
                ->get()
                ->getResultArray(),
        ], 'Tambah Kontrak');
    }

    public function store()
    {
        $rules = [
            'id_kamar'    => 'required|integer',
            'id_penyewa'  => 'required|integer',
            'tgl_mulai'   => 'required|valid_date',
            'tgl_selesai' => 'required|valid_date',
            'deposit'     => 'required|numeric|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mulai   = $this->request->getPost('tgl_mulai');
        $selesai = $this->request->getPost('tgl_selesai');

        if ($selesai <= $mulai) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai harus setelah tanggal mulai.');
        }

        $kamar = (new KamarModel())->find((int) $this->request->getPost('id_kamar'));
        if (! $kamar || $kamar['status'] !== 'kosong') {
            return redirect()->back()->withInput()->with('error', 'Kamar tidak tersedia untuk kontrak baru.');
        }

        $db = Database::connect();
        $db->transStart();

        try {
            (new KontrakModel())->insert([
                'id_kamar'    => (int) $this->request->getPost('id_kamar'),
                'id_penyewa'  => (int) $this->request->getPost('id_penyewa'),
                'tgl_mulai'   => $mulai,
                'tgl_selesai' => $selesai,
                'deposit'     => $this->request->getPost('deposit'),
                'status'      => 'aktif',
            ]);

            (new KamarModel())->update((int) $this->request->getPost('id_kamar'), ['status' => 'terisi']);
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Kontrak gagal disimpan. Kamar mungkin sudah punya kontrak aktif.');
        }

        $db->transComplete();

        return redirect()->to('/kontrak')->with('success', 'Kontrak berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $row = (new KontrakModel())->find($id);
        if (! $row) {
            return redirect()->to('/kontrak')->with('error', 'Kontrak tidak ditemukan.');
        }

        $db      = Database::connect();
        $detail  = $db->table('kontrak c')
            ->select('c.*, p.nama AS penyewa, k.nomor AS kamar, b.nama_gedung')
            ->join('penyewa p', 'p.id_penyewa = c.id_penyewa')
            ->join('kamar k', 'k.id_kamar = c.id_kamar')
            ->join('bangunan b', 'b.id_bangunan = k.id_bangunan')
            ->where('c.id_kontrak', $id)
            ->get()
            ->getRowArray();

        return $this->render('kontrak/form', [
            'active' => 'kontrak',
            'row'    => $detail,
        ], 'Ubah Kontrak');
    }

    public function update(int $id)
    {
        $model = new KontrakModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/kontrak')->with('error', 'Kontrak tidak ditemukan.');
        }

        $rules = [
            'tgl_mulai'   => 'required|valid_date',
            'tgl_selesai' => 'required|valid_date',
            'deposit'     => 'required|numeric|greater_than_equal_to[0]',
            'status'      => 'required|in_list[aktif,selesai,batal]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $status = $this->request->getPost('status');
        $db     = Database::connect();
        $db->transStart();

        try {
            $model->update($id, [
                'tgl_mulai'   => $this->request->getPost('tgl_mulai'),
                'tgl_selesai' => $this->request->getPost('tgl_selesai'),
                'deposit'     => $this->request->getPost('deposit'),
                'status'      => $status,
            ]);

            (new KamarModel())->update((int) $row['id_kamar'], [
                'status' => $status === 'aktif' ? 'terisi' : 'kosong',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Perubahan gagal: kamar mungkin sudah punya kontrak aktif lain.');
        }

        $db->transComplete();

        return redirect()->to('/kontrak')->with('success', 'Kontrak berhasil diperbarui.');
    }

    public function akhiri(int $id)
    {
        $model = new KontrakModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/kontrak')->with('error', 'Kontrak tidak ditemukan.');
        }

        $db = Database::connect();
        $db->transStart();
        $model->update($id, ['status' => 'selesai']);
        (new KamarModel())->update((int) $row['id_kamar'], ['status' => 'kosong']);
        $db->transComplete();

        return redirect()->to('/kontrak')->with('success', 'Kontrak diakhiri dan kamar kembali kosong.');
    }
}
