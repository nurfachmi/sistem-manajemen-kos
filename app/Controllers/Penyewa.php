<?php

namespace App\Controllers;

use App\Models\PenyewaModel;

class Penyewa extends BaseController
{
    public function index()
    {
        return $this->render('penyewa/index', [
            'active' => 'penyewa',
            'rows'   => (new PenyewaModel())->orderBy('nama')->findAll(),
        ], 'Penyewa');
    }

    public function create()
    {
        return $this->render('penyewa/form', [
            'active' => 'penyewa',
            'row'    => null,
        ], 'Tambah Penyewa');
    }

    public function store()
    {
        $rules = [
            'nama'  => 'required|max_length[100]',
            'no_hp' => 'required|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            (new PenyewaModel())->insert($this->payload());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Nomor HP atau email sudah terdaftar.');
        }

        return redirect()->to('/penyewa')->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = (new PenyewaModel())->find($id);
        if (! $row) {
            return redirect()->to('/penyewa')->with('error', 'Penyewa tidak ditemukan.');
        }

        return $this->render('penyewa/form', [
            'active' => 'penyewa',
            'row'    => $row,
        ], 'Ubah Penyewa');
    }

    public function update(int $id)
    {
        $model = new PenyewaModel();
        if (! $model->find($id)) {
            return redirect()->to('/penyewa')->with('error', 'Penyewa tidak ditemukan.');
        }

        $rules = [
            'nama'  => 'required|max_length[100]',
            'no_hp' => 'required|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $model->update($id, $this->payload());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Nomor HP atau email sudah terdaftar.');
        }

        return redirect()->to('/penyewa')->with('success', 'Penyewa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            (new PenyewaModel())->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/penyewa')->with('error', 'Penyewa tidak bisa dihapus karena masih punya kontrak.');
        }

        return redirect()->to('/penyewa')->with('success', 'Penyewa berhasil dihapus.');
    }

    private function payload(): array
    {
        $email = trim((string) $this->request->getPost('email'));

        return [
            'nama'           => $this->request->getPost('nama'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'email'          => $email === '' ? null : $email,
            'pekerjaan'      => $this->request->getPost('pekerjaan'),
            'kontak_darurat' => $this->request->getPost('kontak_darurat'),
        ];
    }
}
