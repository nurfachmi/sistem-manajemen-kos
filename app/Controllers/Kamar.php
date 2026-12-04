<?php

namespace App\Controllers;

use App\Models\BangunanModel;
use App\Models\KamarModel;
use Config\Database;

class Kamar extends BaseController
{
    public function index()
    {
        $db      = Database::connect();
        $builder = $db->table('kamar k')
            ->select('k.*, b.nama_gedung')
            ->join('bangunan b', 'b.id_bangunan = k.id_bangunan');

        $gedung = $this->request->getGet('gedung');
        if ($gedung) {
            $builder->where('k.id_bangunan', (int) $gedung);
        }

        $status = $this->request->getGet('status');
        if ($status) {
            $builder->where('k.status', $status);
        }

        $rows = $builder->orderBy('b.nama_gedung')->orderBy('k.nomor')->get()->getResultArray();

        return $this->render('kamar/index', [
            'active'     => 'kamar',
            'rows'       => $rows,
            'gedungList' => (new BangunanModel())->orderBy('nama_gedung')->findAll(),
            'filter'     => ['gedung' => $gedung, 'status' => $status],
        ], 'Kamar');
    }

    public function create()
    {
        return $this->render('kamar/form', [
            'active'     => 'kamar',
            'row'        => null,
            'gedungList' => (new BangunanModel())->orderBy('nama_gedung')->findAll(),
        ], 'Tambah Kamar');
    }

    public function store()
    {
        $rules = [
            'id_bangunan' => 'required|integer',
            'nomor'       => 'required|max_length[10]',
            'tipe'        => 'required|max_length[30]',
            'tarif_sewa'  => 'required|numeric|greater_than_equal_to[0]',
            'status'      => 'required|in_list[kosong,terisi,maintenance]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            (new KamarModel())->insert([
                'id_bangunan' => (int) $this->request->getPost('id_bangunan'),
                'nomor'       => $this->request->getPost('nomor'),
                'tipe'        => $this->request->getPost('tipe'),
                'tarif_sewa'  => $this->request->getPost('tarif_sewa'),
                'status'      => $this->request->getPost('status'),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Nomor kamar sudah dipakai di gedung tersebut.');
        }

        return redirect()->to('/kamar')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = (new KamarModel())->find($id);
        if (! $row) {
            return redirect()->to('/kamar')->with('error', 'Kamar tidak ditemukan.');
        }

        return $this->render('kamar/form', [
            'active'     => 'kamar',
            'row'        => $row,
            'gedungList' => (new BangunanModel())->orderBy('nama_gedung')->findAll(),
        ], 'Ubah Kamar');
    }

    public function update(int $id)
    {
        $model = new KamarModel();
        if (! $model->find($id)) {
            return redirect()->to('/kamar')->with('error', 'Kamar tidak ditemukan.');
        }

        $rules = [
            'id_bangunan' => 'required|integer',
            'nomor'       => 'required|max_length[10]',
            'tipe'        => 'required|max_length[30]',
            'tarif_sewa'  => 'required|numeric|greater_than_equal_to[0]',
            'status'      => 'required|in_list[kosong,terisi,maintenance]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $model->update($id, [
                'id_bangunan' => (int) $this->request->getPost('id_bangunan'),
                'nomor'       => $this->request->getPost('nomor'),
                'tipe'        => $this->request->getPost('tipe'),
                'tarif_sewa'  => $this->request->getPost('tarif_sewa'),
                'status'      => $this->request->getPost('status'),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Nomor kamar sudah dipakai di gedung tersebut.');
        }

        return redirect()->to('/kamar')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new KamarModel())->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/kamar')->with('error', 'Kamar tidak bisa dihapus karena masih punya kontrak atau tagihan.');
        }

        return redirect()->to('/kamar')->with('success', 'Kamar berhasil dihapus.');
    }
}
