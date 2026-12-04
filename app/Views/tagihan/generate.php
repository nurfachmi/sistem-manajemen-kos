<?php $rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>
<div class="page-head">
    <div>
        <p class="mt-0">Buat tagihan untuk semua kontrak aktif pada periode tertentu.</p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('tagihan') ?>">Kembali</a>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head"><h2>Pengaturan tagihan</h2></div>
        <div class="card-body">
            <form method="post" action="<?= base_url('tagihan/generate') ?>">
                <div class="field">
                    <label for="periode">Periode tagihan</label>
                    <input type="month" id="periode" name="periode" value="<?= esc(old('periode', $periode)) ?>" required>
                    <span class="help">Jatuh tempo otomatis tanggal 5 pada bulan tersebut.</span>
                </div>

                <div class="alert success" style="margin-top:16px">
                    Tagihan dibuat dari tarif sewa ditambah listrik dan air flat per kamar.
                    Kontrak yang sudah punya tagihan pada periode ini akan dilewati.
                </div>

                <div class="form-actions">
                    <button class="btn" type="submit">Buat tagihan sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Kontrak aktif</h2>
            <span class="muted"><?= count($kontrakAktif) ?> kontrak</span>
        </div>
        <div class="table-wrap">
            <?php if (empty($kontrakAktif)): ?>
                <div class="empty">Tidak ada kontrak aktif.</div>
            <?php else: ?>
                <table class="data">
                    <thead>
                        <tr><th>Penyewa</th><th>Kamar</th><th class="num">Tarif</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kontrakAktif as $k): ?>
                            <tr>
                                <td><?= esc($k['penyewa']) ?></td>
                                <td><?= esc($k['nama_gedung']) ?> / <?= esc($k['kamar']) ?></td>
                                <td class="num"><?= $rupiah($k['tarif_sewa']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
