<?php
$isEdit = ! empty($row);
$action = $isEdit ? base_url('kontrak/' . $row['id_kontrak']) : base_url('kontrak');
$value  = static fn (string $key, $default = '') => old($key, $isEdit ? ($row[$key] ?? $default) : $default);
?>
<div class="page-head">
    <div>
        <p class="mt-0"><?= $isEdit ? 'Perbarui tanggal, deposit, atau status kontrak.' : 'Buat kontrak untuk kamar yang masih kosong.' ?></p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('kontrak') ?>">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($isEdit): ?>
            <div class="kv" style="margin-bottom:22px">
                <dt>Penyewa</dt><dd><?= esc($row['penyewa']) ?></dd>
                <dt>Kamar</dt><dd><?= esc($row['nama_gedung']) ?> / <?= esc($row['kamar']) ?></dd>
            </div>
            <div class="divider"></div>
        <?php endif; ?>

        <form method="post" action="<?= $action ?>">
            <?php if (! $isEdit): ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="id_penyewa">Penyewa</label>
                        <select id="id_penyewa" name="id_penyewa" required>
                            <option value="">Pilih penyewa</option>
                            <?php foreach ($penyewa as $p): ?>
                                <option value="<?= $p['id_penyewa'] ?>" <?= (string) $value('id_penyewa') === (string) $p['id_penyewa'] ? 'selected' : '' ?>>
                                    <?= esc($p['nama']) ?> — <?= esc($p['no_hp']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="id_kamar">Kamar kosong</label>
                        <select id="id_kamar" name="id_kamar" required>
                            <option value="">Pilih kamar</option>
                            <?php foreach ($kamarList as $k): ?>
                                <option value="<?= $k['id_kamar'] ?>" <?= (string) $value('id_kamar') === (string) $k['id_kamar'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_gedung']) ?> / <?= esc($k['nomor']) ?> — Rp <?= number_format((float) $k['tarif_sewa'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            <?php endif; ?>

                <div class="form-grid" <?= $isEdit ? '' : 'style="margin-top:16px"' ?>>
                    <div class="field">
                        <label for="tgl_mulai">Tanggal mulai</label>
                        <input type="date" id="tgl_mulai" name="tgl_mulai" value="<?= esc($value('tgl_mulai', date('Y-m-d'))) ?>" required>
                    </div>
                    <div class="field">
                        <label for="tgl_selesai">Tanggal selesai</label>
                        <input type="date" id="tgl_selesai" name="tgl_selesai" value="<?= esc($value('tgl_selesai', date('Y-m-d', strtotime('+1 year')))) ?>" required>
                    </div>
                    <div class="field">
                        <label for="deposit">Deposit</label>
                        <input type="number" id="deposit" name="deposit" min="0" step="1000" value="<?= esc($value('deposit', 0)) ?>" required>
                    </div>
                    <?php if ($isEdit): ?>
                        <div class="field">
                            <label for="status">Status kontrak</label>
                            <select id="status" name="status" required>
                                <?php foreach (['aktif', 'selesai', 'batal'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $value('status') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help">Status non-aktif akan mengosongkan kamar.</span>
                        </div>
                    <?php endif; ?>
                </div>

            <div class="form-actions">
                <button class="btn" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Buat kontrak' ?></button>
                <a class="btn ghost" href="<?= base_url('kontrak') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
