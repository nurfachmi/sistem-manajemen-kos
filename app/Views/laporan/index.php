<?php
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
<div class="page-head">
    <div>
        <p class="mt-0">Rekap okupansi, tunggakan, dan pendapatan.</p>
    </div>
    <div class="actions">
        <button class="btn ghost" type="button" onclick="window.print()">Cetak</button>
    </div>
</div>

<div class="grid grid-3">
    <div class="card stat">
        <div class="label">Total tunggakan</div>
        <div class="value" style="font-size:24px;color:var(--accent)"><?= $rupiah($totalSisa) ?></div>
        <div class="hint"><?= count($tunggakan) ?> tagihan belum lunas</div>
    </div>
    <div class="card stat sage">
        <div class="label">Pendapatan <?= $filterBulan !== '' ? esc($filterBulan) : 'tercatat' ?></div>
        <div class="value" style="font-size:24px"><?= $rupiah($totalPendapatan) ?></div>
        <div class="hint">Dari pembayaran yang masuk</div>
    </div>
    <div class="card stat">
        <div class="label">Gedung</div>
        <div class="value"><?= count($okupansi) ?></div>
        <div class="hint">Dalam satu kompleks</div>
    </div>
</div>

<div class="card mt-16">
    <div class="card-head"><h2>Okupansi per gedung</h2></div>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Gedung</th>
                    <th class="num">Kamar</th>
                    <th class="num">Terisi</th>
                    <th class="num">Kosong</th>
                    <th class="num">Maintenance</th>
                    <th style="width:180px">Okupansi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($okupansi as $o): ?>
                    <tr>
                        <td><strong style="color:var(--ink)"><?= esc($o['nama_gedung']) ?></strong></td>
                        <td class="num"><?= (int) $o['total_kamar'] ?></td>
                        <td class="num"><?= (int) $o['kamar_terisi'] ?></td>
                        <td class="num"><?= (int) $o['kamar_kosong'] ?></td>
                        <td class="num"><?= (int) $o['kamar_maintenance'] ?></td>
                        <td>
                            <div class="flex" style="gap:8px">
                                <div class="progress" style="flex:1"><span style="width:<?= max(0, min(100, (float) $o['okupansi_persen'])) ?>%"></span></div>
                                <span class="small muted"><?= number_format((float) $o['okupansi_persen'], 1, ',', '.') ?>%</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-16">
    <div class="card-head"><h2>Tunggakan</h2></div>
    <div class="table-wrap">
        <?php if (empty($tunggakan)): ?>
            <div class="empty">Tidak ada tunggakan.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Jatuh tempo</th>
                        <th class="num">Total</th>
                        <th class="num">Dibayar</th>
                        <th class="num">Sisa</th>
                        <th class="num">Umur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tunggakan as $t): ?>
                        <tr>
                            <td><?= esc($t['penyewa']) ?></td>
                            <td><?= esc($t['nama_gedung']) ?> / <?= esc($t['kamar']) ?></td>
                            <td class="mono"><?= esc($t['periode']) ?></td>
                            <td class="small"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="num"><?= $rupiah($t['total']) ?></td>
                            <td class="num"><?= $rupiah($t['dibayar']) ?></td>
                            <td class="num"><?= $rupiah($t['sisa']) ?></td>
                            <td class="num">
                                <?php if ((int) $t['umur_hari'] > 7): ?>
                                    <span class="badge bad"><?= (int) $t['umur_hari'] ?> hari</span>
                                <?php elseif ((int) $t['umur_hari'] >= 0): ?>
                                    <span class="badge warn"><?= (int) $t['umur_hari'] ?> hari</span>
                                <?php else: ?>
                                    <span class="badge muted">Belum jatuh tempo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-16">
    <div class="card-head">
        <h2>Pendapatan per bulan</h2>
        <form class="flex" method="get" action="<?= base_url('laporan') ?>">
            <select name="bulan" style="min-width:150px">
                <option value="">Semua bulan</option>
                <?php foreach ($bulanList as $b): ?>
                    <option value="<?= esc($b) ?>" <?= $filterBulan === $b ? 'selected' : '' ?>><?= esc($b) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn ghost small" type="submit">Filter</button>
        </form>
    </div>
    <div class="table-wrap">
        <?php if (empty($pendapatan)): ?>
            <div class="empty">Belum ada data pembayaran.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr><th>Bulan</th><th>Gedung</th><th class="num">Transaksi</th><th class="num">Pendapatan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pendapatan as $p): ?>
                        <tr>
                            <td class="mono"><?= esc($p['bulan']) ?></td>
                            <td><?= esc($p['nama_gedung']) ?></td>
                            <td class="num"><?= (int) $p['jumlah_transaksi'] ?></td>
                            <td class="num"><?= $rupiah($p['pendapatan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
