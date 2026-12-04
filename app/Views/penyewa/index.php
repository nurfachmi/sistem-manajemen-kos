<div class="page-head">
    <div>
        <p class="mt-0">Data penyewa yang tercatat di Kos Melati.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= base_url('penyewa/create') ?>">Tambah penyewa</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <div class="empty">Belum ada penyewa.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Pekerjaan</th>
                        <th>Kontak darurat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><strong style="color:var(--ink)"><?= esc($r['nama']) ?></strong></td>
                            <td class="mono"><?= esc($r['no_hp']) ?></td>
                            <td><?= esc($r['email'] ?? '—') ?></td>
                            <td><?= esc($r['pekerjaan'] ?? '—') ?></td>
                            <td class="small muted"><?= esc($r['kontak_darurat'] ?? '—') ?></td>
                            <td class="num">
                                <div class="flex" style="justify-content:flex-end">
                                    <a class="btn ghost small" href="<?= base_url('penyewa/' . $r['id_penyewa'] . '/edit') ?>">Ubah</a>
                                    <form method="post" action="<?= base_url('penyewa/' . $r['id_penyewa'] . '/delete') ?>" onsubmit="return confirm('Hapus penyewa ini?')">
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
