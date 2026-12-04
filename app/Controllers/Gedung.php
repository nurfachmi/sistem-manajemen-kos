<?php

namespace App\Controllers;

use App\Models\BangunanModel;
use App\Models\LokasiModel;
use Config\Database;

class Gedung extends BaseController
{
    public function index()
    {
        $db   = Database::connect();
        $rows = $db->table('bangunan b')
            ->select('b.*, l.nama_lokasi, (SELECT COUNT(*) FROM kamar k WHERE k.id_bangunan = b.id_bangunan) AS jumlah_kamar')
            ->join('lokasi l', 'l.id_lokasi = b.id_lokasi', 'left')
            ->orderBy('b.id_bangunan')
            ->get()
            ->getResultArray();

        return $this->render('gedung/index', [
            'active' => 'gedung',
            'rows'   => $rows,
        ], 'Gedung');
    }

    public function create()
    {
        return $this->render('gedung/form', [
            'active'  => 'gedung',
            'row'     => null,
            'lokasi'  => (new LokasiModel())->orderBy('id_lokasi')->first(),
        ], 'Tambah Gedung');
    }

    public function store()
    {
        $rules = [
            'nama_gedung'  => 'required|max_length[60]',
            'jumlah_lantai' => 'required|integer|greater_than_equal_to[1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new BangunanModel())->insert([
            'id_lokasi'     => (int) $this->request->getPost('id_lokasi'),
            'nama_gedung'   => $this->request->getPost('nama_gedung'),
            'jumlah_lantai' => (int) $this->request->getPost('jumlah_lantai'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/gedung')->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = (new BangunanModel())->find($id);
        if (! $row) {
            return redirect()->to('/gedung')->with('error', 'Gedung tidak ditemukan.');
        }

        return $this->render('gedung/form', [
            'active' => 'gedung',
            'row'    => $row,
            'lokasi' => (new LokasiModel())->orderBy('id_lokasi')->first(),
        ], 'Ubah Gedung');
    }

    public function update(int $id)
    {
        $model = new BangunanModel();
        if (! $model->find($id)) {
            return redirect()->to('/gedung')->with('error', 'Gedung tidak ditemukan.');
        }

        $rules = [
            'nama_gedung'   => 'required|max_length[60]',
            'jumlah_lantai' => 'required|integer|greater_than_equal_to[1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nama_gedung'   => $this->request->getPost('nama_gedung'),
            'jumlah_lantai' => (int) $this->request->getPost('jumlah_lantai'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/gedung')->with('success', 'Gedung berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new BangunanModel())->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/gedung')->with('error', 'Gedung tidak bisa dihapus karena masih memiliki kamar.');
        }

        return redirect()->to('/gedung')->with('success', 'Gedung berhasil dihapus.');
    }
}
