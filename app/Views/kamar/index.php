<?php
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$badge  = static function (string $status): array {
    return match ($status) {
        'terisi'      => ['ok', 'Terisi'],
        'maintenance' => ['warn', 'Maintenance'],
        default       => ['muted', 'Kosong'],
    };
};
?>
<div class="page-head">
    <div>
        <p class="mt-0">Daftar kamar beserta tarif dan statusnya.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= base_url('kamar/create') ?>">Tambah kamar</a>
    </div>
</div>

<div class="card" style="margin-bottom:16px">
    <div class="card-body">
        <form class="filters" method="get" action="<?= base_url('kamar') ?>">
            <div class="field">
                <label for="gedung">Gedung</label>
                <select id="gedung" name="gedung">
                    <option value="">Semua gedung</option>
                    <?php foreach ($gedungList as $g): ?>
                        <option value="<?= $g['id_bangunan'] ?>" <?= (string) $filter['gedung'] === (string) $g['id_bangunan'] ? 'selected' : '' ?>>
                            <?= esc($g['nama_gedung']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <?php foreach (['kosong', 'terisi', 'maintenance'] as $s): ?>
                        <option value="<?= $s ?>" <?= $filter['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn ghost" type="submit">Terapkan</button>
            <a class="btn ghost" href="<?= base_url('kamar') ?>">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <div class="empty">Tidak ada kamar yang cocok dengan filter.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Gedung</th>
                        <th>Nomor</th>
                        <th>Tipe</th>
                        <th class="num">Tarif / bulan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): [$cls, $label] = $badge($r['status']); ?>
                        <tr>
                            <td><?= esc($r['nama_gedung']) ?></td>
                            <td><strong style="color:var(--ink)"><?= esc($r['nomor']) ?></strong></td>
                            <td><?= esc($r['tipe']) ?></td>
                            <td class="num"><?= $rupiah($r['tarif_sewa']) ?></td>
                            <td><span class="badge <?= $cls ?>"><?= $label ?></span></td>
                            <td class="num">
                                <div class="flex" style="justify-content:flex-end">
                                    <a class="btn ghost small" href="<?= base_url('kamar/' . $r['id_kamar'] . '/edit') ?>">Ubah</a>
                                    <form method="post" action="<?= base_url('kamar/' . $r['id_kamar'] . '/delete') ?>" onsubmit="return confirm('Hapus kamar ini?')">
                                        <button class="btn danger small" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
