<?php $errors = session()->getFlashdata('errors'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · KosMelati</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="brand-mark">K</span>
            <div>
                <strong style="color:#2b2118">KosMelati</strong><br>
                <small class="muted">Manajemen Kos &amp; Kontrakan</small>
            </div>
        </div>

        <h1>Masuk</h1>
        <p class="sub">Gunakan akun pengelola untuk mengakses dashboard.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (! empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>">
            <div class="field" style="margin-bottom:14px">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" autofocus required>
            </div>
            <div class="field" style="margin-bottom:18px">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn" type="submit" style="width:100%">Masuk</button>
        </form>

        <div class="auth-hint">
            <strong>Akun demo:</strong><br>
            admin / admin123 &nbsp;·&nbsp; owner / owner123
        </div>
    </div>
</div>
</body>
</html>
