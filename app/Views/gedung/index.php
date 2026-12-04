<?php $rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>
<div class="page-head">
    <div>
        <p class="mt-0">Kelola gedung yang berada di dalam kompleks Kos Melati.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= base_url('gedung/create') ?>">Tambah gedung</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <div class="empty">Belum ada gedung. Tambahkan gedung pertama.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Gedung</th>
                        <th>Lokasi</th>
                        <th>Lantai</th>
                        <th class="num">Kamar</th>
                        <th>Keterangan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><strong style="color:var(--ink)"><?= esc($r['nama_gedung']) ?></strong></td>
                            <td><?= esc($r['nama_lokasi']) ?></td>
                            <td><?= (int) $r['jumlah_lantai'] ?></td>
                            <td class="num"><?= (int) $r['jumlah_kamar'] ?></td>
                            <td class="small muted"><?= esc($r['keterangan'] ?? '—') ?></td>
                            <td class="num">
                                <div class="flex" style="justify-content:flex-end">
                                    <a class="btn ghost small" href="<?= base_url('gedung/' . $r['id_bangunan'] . '/edit') ?>">Ubah</a>
                                    <form method="post" action="<?= base_url('gedung/' . $r['id_bangunan'] . '/delete') ?>" onsubmit="return confirm('Hapus gedung ini?')">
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
