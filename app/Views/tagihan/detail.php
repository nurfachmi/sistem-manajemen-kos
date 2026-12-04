<?php
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$badge  = static fn (string $s): array => match ($s) {
    'lunas'    => ['ok', 'Lunas'],
    'sebagian' => ['warn', 'Sebagian'],
    default    => ['bad', 'Belum bayar'],
};
[$cls, $label] = $badge($row['status']);
?>
<div class="page-head">
    <div>
        <p class="mt-0">Tagihan <?= esc($row['periode']) ?> · <?= esc($row['penyewa']) ?></p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('tagihan') ?>">Kembali</a>
    </div>
</div>

<div class="card" style="margin-bottom:16px">
    <div class="card-body">
        <div class="flex between wrap">
            <div>
                <div class="muted small">Penyewa</div>
                <strong style="color:var(--ink);font-size:16px"><?= esc($row['penyewa']) ?></strong>
                <div class="small muted"><?= esc($row['no_hp']) ?></div>
            </div>
            <div>
                <div class="muted small">Kamar</div>
                <strong style="color:var(--ink)"><?= esc($row['nama_gedung']) ?> / <?= esc($row['kamar']) ?></strong>
                <div class="small muted"><?= esc($row['tipe']) ?></div>
            </div>
            <div>
                <div class="muted small">Periode</div>
                <strong style="color:var(--ink)"><?= esc($row['periode']) ?></strong>
                <div class="small muted">Jatuh tempo <?= date('d M Y', strtotime($row['jatuh_tempo'])) ?></div>
            </div>
            <div>
                <div class="muted small">Status</div>
                <span class="badge <?= $cls ?>"><?= $label ?></span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head"><h2>Komponen tagihan</h2></div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Jenis</th><th>Keterangan</th><th class="num">Nominal</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($komponen as $k): ?>
                        <tr>
                            <td><span class="badge accent"><?= ucfirst($k['jenis']) ?></span></td>
                            <td class="small muted"><?= esc($k['keterangan'] ?? '—') ?></td>
                            <td class="num"><?= $rupiah($k['nominal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" style="text-align:right">Total</th>
                        <th class="num"><?= $rupiah($row['total']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Pembayaran</h2></div>
        <div class="card-body">
            <div class="flex between" style="margin-bottom:10px">
                <span class="muted">Sudah dibayar</span>
                <strong style="color:var(--sage)"><?= $rupiah($dibayar) ?></strong>
            </div>
            <div class="flex between" style="margin-bottom:16px">
                <span class="muted">Sisa tagihan</span>
                <span class="amount <?= $sisa > 0 ? 'accent' : '' ?>"><?= $rupiah($sisa) ?></span>
            </div>

            <?php if ($sisa <= 0): ?>
                <div class="alert success" style="margin-bottom:0">Tagihan ini sudah lunas.</div>
            <?php else: ?>
                <div class="divider"></div>
                <form method="post" action="<?= base_url('tagihan/' . $row['id_tagihan'] . '/bayar') ?>">
                    <div class="form-grid">
                        <div class="field">
                            <label for="nominal">Nominal</label>
                            <input type="number" id="nominal" name="nominal" min="1" step="1" value="<?= esc(old('nominal', (int) $sisa)) ?>" required>
                        </div>
                        <div class="field">
                            <label for="tgl_bayar">Tanggal bayar</label>
                            <input type="date" id="tgl_bayar" name="tgl_bayar" value="<?= esc(old('tgl_bayar', date('Y-m-d'))) ?>" required>
                        </div>
                        <div class="field">
                            <label for="metode">Metode</label>
                            <select id="metode" name="metode" required>
                                <option value="transfer">Transfer</option>
                                <option value="tunai">Tunai</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="bukti">Bukti / referensi</label>
                            <input type="text" id="bukti" name="bukti" placeholder="Opsional">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn" type="submit">Catat pembayaran</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card mt-16">
    <div class="card-head"><h2>Riwayat pembayaran</h2></div>
    <div class="table-wrap">
        <?php if (empty($pembayaran)): ?>
            <div class="empty">Belum ada pembayaran.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr><th>Tanggal</th><th>Metode</th><th>Bukti</th><th class="num">Nominal</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pembayaran as $p): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($p['tgl_bayar'])) ?></td>
                            <td><span class="badge muted"><?= ucfirst($p['metode']) ?></span></td>
                            <td class="small muted"><?= esc($p['bukti'] ?? '—') ?></td>
                            <td class="num"><?= $rupiah($p['nominal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
