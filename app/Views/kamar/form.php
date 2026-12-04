<?php
$isEdit = ! empty($row);
$action = $isEdit ? base_url('kamar/' . $row['id_kamar']) : base_url('kamar');
$value  = static fn (string $key, $default = '') => old($key, $isEdit ? ($row[$key] ?? $default) : $default);
?>
<div class="page-head">
    <div>
        <p class="mt-0"><?= $isEdit ? 'Perbarui data kamar.' : 'Tambahkan kamar pada salah satu gedung.' ?></p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('kamar') ?>">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= $action ?>">
            <div class="form-grid">
                <div class="field">
                    <label for="id_bangunan">Gedung</label>
                    <select id="id_bangunan" name="id_bangunan" required>
                        <option value="">Pilih gedung</option>
                        <?php foreach ($gedungList as $g): ?>
                            <option value="<?= $g['id_bangunan'] ?>" <?= (string) $value('id_bangunan') === (string) $g['id_bangunan'] ? 'selected' : '' ?>>
                                <?= esc($g['nama_gedung']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="nomor">Nomor kamar</label>
                    <input type="text" id="nomor" name="nomor" value="<?= esc($value('nomor')) ?>" placeholder="01" required>
                    <span class="help">Nomor cukup unik di dalam gedung yang sama.</span>
                </div>
                <div class="field">
                    <label for="tipe">Tipe</label>
                    <input type="text" id="tipe" name="tipe" value="<?= esc($value('tipe', 'AC')) ?>" placeholder="AC / Non-AC" required>
                </div>
                <div class="field">
                    <label for="tarif_sewa">Tarif sewa per bulan</label>
                    <input type="number" id="tarif_sewa" name="tarif_sewa" min="0" step="1000" value="<?= esc($value('tarif_sewa')) ?>" placeholder="900000" required>
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <?php foreach (['kosong', 'terisi', 'maintenance'] as $s): ?>
                            <option value="<?= $s ?>" <?= $value('status', 'kosong') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Tambah kamar' ?></button>
                <a class="btn ghost" href="<?= base_url('kamar') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
