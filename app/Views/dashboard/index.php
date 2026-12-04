<?php
$rataOkupansi = 0;
if (! empty($okupansi)) {
    $rataOkupansi = array_sum(array_column($okupansi, 'okupansi_persen')) / count($okupansi);
}
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
<div class="page-head">
    <div>
        <p class="mt-0">Ringkasan operasional Kos Melati hari ini.</p>
    </div>
    <div class="actions">
        <a class="btn ghost" href="<?= base_url('tagihan/generate') ?>">Buat tagihan</a>
        <a class="btn" href="<?= base_url('kontrak/create') ?>">Tambah kontrak</a>
    </div>
</div>

<div class="grid grid-4">
    <div class="card stat">
        <div class="label">Total kamar</div>
        <div class="value"><?= number_format($stat['total']) ?></div>
        <div class="hint"><?= $stat['kosong'] ?> kosong · <?= $stat['maintenance'] ?> maintenance</div>
    </div>
    <div class="card stat sage">
        <div class="label">Terisi</div>
        <div class="value"><?= number_format($stat['terisi']) ?></div>
        <div class="hint">Rata-rata okupansi <?= number_format($rataOkupansi, 1, ',', '.') ?>%</div>
    </div>
    <div class="card stat">
        <div class="label">Kontrak aktif</div>
        <div class="value"><?= number_format($kontrakAktif) ?></div>
        <div class="hint">Penyewa yang sedang menempati kamar</div>
    </div>
    <div class="card stat accent">
        <div class="label">Total tunggakan</div>
        <div class="value" style="font-size:24px"><?= $rupiah($totalSisa) ?></div>
        <div class="hint"><?= count($tunggakan) ?> tagihan lewat 7 hari</div>
    </div>
</div>

<div class="grid grid-2 mt-16">
    <div class="card">
        <div class="card-head">
            <h2>Okupansi per gedung</h2>
            <a class="small" href="<?= base_url('laporan') ?>">Lihat laporan</a>
        </div>
        <div class="card-body">
            <?php foreach ($okupansi as $o): ?>
                <div style="margin-bottom:16px">
                    <div class="flex between" style="margin-bottom:6px">
                        <strong style="color:var(--ink)"><?= esc($o['nama_gedung']) ?></strong>
                        <span class="small muted"><?= $o['kamar_terisi'] ?>/<?= $o['total_kamar'] ?> kamar · <?= number_format((float) $o['okupansi_persen'], 1, ',', '.') ?>%</span>
                    </div>
                    <div class="progress <?= (float) $o['okupansi_persen'] >= 50 ? 'sage' : '' ?>">
                        <span style="width: <?= max(0, min(100, (float) $o['okupansi_persen'])) ?>%"></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="divider"></div>
            <div class="flex between small">
                <span class="muted">Pendapatan bulan ini</span>
                <strong style="color:var(--sage)"><?= $rupiah($pendapatan) ?></strong>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Tunggakan teratas</h2>
            <a class="small" href="<?= base_url('tagihan?status=belum_bayar') ?>">Semua tagihan</a>
        </div>
        <div class="table-wrap">
            <?php if (empty($tunggakan)): ?>
                <div class="empty">Tidak ada tunggakan lebih dari 7 hari.</div>
            <?php else: ?>
                <table class="data">
                    <thead>
                        <tr>
                            <th>Penyewa</th>
                            <th>Kamar</th>
                            <th class="num">Sisa</th>
                            <th class="num">Umur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tunggakan as $t): ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('tagihan/' . $t['id_tagihan']) ?>"><?= esc($t['penyewa']) ?></a>
                                    <div class="small muted"><?= esc($t['periode']) ?></div>
                                </td>
                                <td><?= esc($t['nama_gedung']) ?> / <?= esc($t['kamar']) ?></td>
                                <td class="num"><?= $rupiah($t['sisa']) ?></td>
                                <td class="num"><span class="badge bad"><?= (int) $t['umur_hari'] ?> hari</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
