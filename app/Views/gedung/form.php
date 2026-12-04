<?php
$isEdit = ! empty($row);
$action = $isEdit ? base_url('gedung/' . $row['id_bangunan']) : base_url('gedung');
$value  = static fn (string $key, $default = '') => old($key, $isEdit ? ($row[$key] ?? $default) : $default);
?>
<div class="page-head">
    <div>
        <p class="mt-0"><?= $isEdit ? 'Perbarui data gedung.' : 'Tambahkan gedung baru pada kompleks Kos Melati.' ?></p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('gedung') ?>">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (! $lokasi): ?>
            <div class="alert error">Data lokasi belum ada. Jalankan file <span class="mono">database/kosmelati.sql</span> terlebih dahulu.</div>
        <?php endif; ?>

        <form method="post" action="<?= $action ?>">
            <input type="hidden" name="id_lokasi" value="<?= esc($lokasi['id_lokasi'] ?? 1) ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="nama_gedung">Nama gedung</label>
                    <input type="text" id="nama_gedung" name="nama_gedung" value="<?= esc($value('nama_gedung')) ?>" placeholder="Gedung A" required>
                </div>
                <div class="field">
                    <label for="jumlah_lantai">Jumlah lantai</label>
                    <input type="number" id="jumlah_lantai" name="jumlah_lantai" min="1" value="<?= esc($value('jumlah_lantai', 1)) ?>" required>
                </div>
                <div class="field full">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" placeholder="Opsional, misalnya: semua kamar AC"><?= esc($value('keterangan')) ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Tambah gedung' ?></button>
                <a class="btn ghost" href="<?= base_url('gedung') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
