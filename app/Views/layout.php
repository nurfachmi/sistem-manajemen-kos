<?php
/** @var string $title */
/** @var string $active */
/** @var string $content */
$p      = session('pengguna');
$errors = session()->getFlashdata('errors');
$items  = [
    'dashboard' => ['Dashboard', 'dashboard'],
    'gedung'    => ['Gedung', 'gedung'],
    'kamar'     => ['Kamar', 'kamar'],
    'penyewa'   => ['Penyewa', 'penyewa'],
    'kontrak'   => ['Kontrak', 'kontrak'],
    'tagihan'   => ['Tagihan', 'tagihan'],
    'laporan'   => ['Laporan', 'laporan'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · KosMelati</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">K</span>
            <span>
                <strong>KosMelati</strong>
                <small>Manajemen Kos &amp; Kontrakan</small>
            </span>
        </div>

        <nav class="nav">
            <div class="nav-label">Menu</div>
            <?php foreach ($items as $key => [$label, $path]): ?>
                <a class="nav-item <?= $active === $key ? 'active' : '' ?>" href="<?= base_url($path) ?>">
                    <span class="dot"></span><?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-user">
            <div class="avatar"><?= esc(strtoupper(substr($p['nama'] ?? 'U', 0, 1))) ?></div>
            <div>
                <strong><?= esc($p['nama'] ?? '') ?></strong>
                <small><?= esc($p['role'] ?? '') ?></small>
            </div>
            <a class="logout" href="<?= base_url('logout') ?>">Keluar</a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div>
                <h1><?= esc($title) ?></h1>
                <div class="sub">Selamat datang, <?= esc($p['nama'] ?? '') ?>.</div>
            </div>
            <div class="flex small muted"><?= date('d M Y') ?></div>
        </header>

        <main class="content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if (! empty($errors)): ?>
                <div class="alert error">
                    Periksa kembali data berikut:
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>
</body>
</html>
