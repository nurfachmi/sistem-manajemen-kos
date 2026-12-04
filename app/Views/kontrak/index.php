<?php
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$badge  = static fn (string $s): array => match ($s) {
    'aktif'  => ['ok', 'Aktif'],
    'selesai'=> ['muted', 'Selesai'],
    default  => ['bad', 'Batal'],
};
?>
<div class="page-head">
    <div>
        <p class="mt-0">Kontrak sewa menghubungkan penyewa dengan kamar.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= base_url('kontrak/create') ?>">Tambah kontrak</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <div class="empty">Belum ada kontrak.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th class="num">Deposit</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): [$cls, $label] = $badge($r['status']); ?>
                        <tr>
                            <td><strong style="color:var(--ink)"><?= esc($r['penyewa']) ?></strong></td>
                            <td><?= esc($r['nama_gedung']) ?> / <?= esc($r['kamar']) ?></td>
                            <td class="small"><?= date('d M Y', strtotime($r['tgl_mulai'])) ?> — <?= date('d M Y', strtotime($r['tgl_selesai'])) ?></td>
                            <td class="num"><?= $rupiah($r['deposit']) ?></td>
                            <td><span class="badge <?= $cls ?>"><?= $label ?></span></td>
                            <td class="num">
                                <div class="flex" style="justify-content:flex-end">
                                    <a class="btn ghost small" href="<?= base_url('kontrak/' . $r['id_kontrak'] . '/edit') ?>">Ubah</a>
                                    <?php if ($r['status'] === 'aktif'): ?>
                                        <a class="btn danger small" href="<?= base_url('kontrak/' . $r['id_kontrak'] . '/akhiri') ?>" onclick="return confirm('Akhiri kontrak ini? Kamar akan kembali kosong.')">Akhiri</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
