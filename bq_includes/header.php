<?php
// Variabel: $pageTitle (opsional)
$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
$current = basename($_SERVER['SCRIPT_NAME']);
function nav_active(string $file): string {
    return basename($_SERVER['SCRIPT_NAME']) === $file ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('bq_assets/css/style.css') ?>">
</head>
<body>
<div class="bg-bottles" aria-hidden="true">
    <svg width="0" height="0" style="position:absolute"><defs>
        <symbol id="bq-bottle" viewBox="0 0 100 210"><path d="M42 18 H58 V40 C58 54 78 62 78 84 V192 A12 12 0 0 1 66 204 H34 A12 12 0 0 1 22 192 V84 C22 62 42 54 42 40 Z" fill="#ffffff" fill-opacity=".7" stroke="#0F3D36" stroke-opacity=".35" stroke-width="5"/><rect x="39" y="4" width="22" height="14" rx="4" fill="#0F3D36" fill-opacity=".35"/></symbol>
    </defs></svg>
    <?php
    $fb = [[6,34,17,0],[18,22,23,4],[29,44,19,9],[41,28,26,2],[53,38,18,12],[64,24,22,6],[75,46,20,1],[86,30,25,8],[93,20,21,14],[48,52,28,16]];
    foreach ($fb as $b): ?>
        <svg class="fb" style="left:<?= $b[0] ?>%;width:<?= $b[1] ?>px;animation-duration:<?= $b[2] ?>s;animation-delay:-<?= $b[3] ?>s" viewBox="0 0 100 210"><use href="#bq-bottle"/></svg>
    <?php endforeach; ?>
</div>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= url(is_admin() ? 'bq_admin/bq_dashboard.php' : 'bq_home.php') ?>">
            <span class="brand-dot"></span>Bottle<b>Quest</b>
        </a>
        <button class="nav-toggle" aria-label="Menu" onclick="document.querySelector('.nav').classList.toggle('open')">&#9776;</button>
        <nav class="nav">
            <?php if (!is_logged_in()): ?>
                <a href="<?= url('bq_home.php') ?>"<?= nav_active('bq_home.php') ?>>Beranda</a>
                <a href="<?= url('bq_leaderboard.php') ?>"<?= nav_active('bq_leaderboard.php') ?>>Leaderboard</a>
                <a href="<?= url('bq_login.php') ?>"<?= nav_active('bq_login.php') ?>>Login</a>
                <a class="btn btn-small" href="<?= url('bq_register.php') ?>">Daftar</a>
            <?php elseif (is_admin()): ?>
                <a href="<?= url('bq_admin/bq_dashboard.php') ?>"<?= nav_active('bq_dashboard.php') ?>>Dashboard</a>
                <a href="<?= url('bq_admin/bq_deposit.php') ?>"<?= nav_active('bq_deposit.php') ?>>Input Setoran</a>
                <a href="<?= url('bq_admin/bq_users.php') ?>"<?= nav_active('bq_users.php') ?>>Data Pengguna</a>
                <a href="<?= url('bq_leaderboard.php') ?>"<?= nav_active('bq_leaderboard.php') ?>>Leaderboard</a>
                <a class="btn btn-small btn-ghost" href="<?= url('bq_logout.php') ?>">Logout</a>
            <?php else: ?>
                <a href="<?= url('bq_profile.php') ?>"<?= nav_active('bq_profile.php') ?>>Profil &amp; Reward</a>
                <a href="<?= url('bq_leaderboard.php') ?>"<?= nav_active('bq_leaderboard.php') ?>>Leaderboard</a>
                <a class="btn btn-small btn-ghost" href="<?= url('bq_logout.php') ?>">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
