<?php
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$badge  = static fn (string $s): array => match ($s) {
    'lunas'       => ['ok', 'Lunas'],
    'sebagian'    => ['warn', 'Sebagian'],
    default       => ['bad', 'Belum bayar'],
};
?>
<div class="page-head">
    <div>
        <p class="mt-0">Tagihan bulanan per kontrak. Total dihitung otomatis dari komponen.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= base_url('tagihan/generate') ?>">Buat tagihan</a>
    </div>
</div>

<div class="card" style="margin-bottom:16px">
    <div class="card-body">
        <form class="filters" method="get" action="<?= base_url('tagihan') ?>">
            <div class="field">
                <label for="periode">Periode</label>
                <select id="periode" name="periode">
                    <option value="">Semua periode</option>
                    <?php foreach ($periodeList as $p): ?>
                        <option value="<?= esc($p) ?>" <?= $filter['periode'] === $p ? 'selected' : '' ?>><?= esc($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <?php foreach (['belum_bayar', 'sebagian', 'lunas'] as $s): ?>
                        <option value="<?= $s ?>" <?= $filter['status'] === $s ? 'selected' : '' ?>>
                            <?= $s === 'belum_bayar' ? 'Belum bayar' : ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn ghost" type="submit">Terapkan</button>
            <a class="btn ghost" href="<?= base_url('tagihan') ?>">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <div class="empty">Belum ada tagihan untuk filter ini.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Penyewa</th>
                        <th>Kamar</th>
                        <th class="num">Total</th>
                        <th class="num">Dibayar</th>
                        <th class="num">Sisa</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): [$cls, $label] = $badge($r['status']); $sisa = max(0, (float) $r['total'] - (float) $r['dibayar']); ?>
                        <tr>
                            <td class="mono"><?= esc($r['periode']) ?></td>
                            <td><strong style="color:var(--ink)"><?= esc($r['penyewa']) ?></strong></td>
                            <td><?= esc($r['nama_gedung']) ?> / <?= esc($r['kamar']) ?></td>
                            <td class="num"><?= $rupiah($r['total']) ?></td>
                            <td class="num"><?= $rupiah($r['dibayar']) ?></td>
                            <td class="num"><?= $rupiah($sisa) ?></td>
                            <td><span class="badge <?= $cls ?>"><?= $label ?></span></td>
                            <td class="num"><a class="btn ghost small" href="<?= base_url('tagihan/' . $r['id_tagihan']) ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
