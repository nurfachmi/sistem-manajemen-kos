<?php
$isEdit = ! empty($row);
$action = $isEdit ? base_url('penyewa/' . $row['id_penyewa']) : base_url('penyewa');
$value  = static fn (string $key, $default = '') => old($key, $isEdit ? ($row[$key] ?? $default) : $default);
?>
<div class="page-head">
    <div>
        <p class="mt-0"><?= $isEdit ? 'Perbarui data penyewa.' : 'Daftarkan penyewa baru.' ?></p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('penyewa') ?>">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= $action ?>">
            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="<?= esc($value('nama')) ?>" required>
                </div>
                <div class="field">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="<?= esc($value('no_hp')) ?>" placeholder="0812-xxxx-xxxx" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc($value('email')) ?>" placeholder="opsional">
                </div>
                <div class="field">
                    <label for="pekerjaan">Pekerjaan</label>
                    <input type="text" id="pekerjaan" name="pekerjaan" value="<?= esc($value('pekerjaan')) ?>" placeholder="Mahasiswa / Karyawan">
                </div>
                <div class="field full">
                    <label for="kontak_darurat">Kontak darurat</label>
                    <input type="text" id="kontak_darurat" name="kontak_darurat" value="<?= esc($value('kontak_darurat')) ?>" placeholder="Nama dan nomor telepon">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Tambah penyewa' ?></button>
                <a class="btn ghost" href="<?= base_url('penyewa') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
