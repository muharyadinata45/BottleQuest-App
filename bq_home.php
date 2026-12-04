<?php
require_once __DIR__ . '/bq_includes/config.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'bq_admin/bq_dashboard.php' : 'bq_profile.php');
}

$totals = $pdo->query("SELECT COALESCE(SUM(quantity),0) AS bottles, COUNT(DISTINCT user_id) AS donors FROM deposits")->fetch();

$pageTitle = 'Beranda';
require __DIR__ . '/bq_includes/header.php';
?>
<section class="hero-game">
    <div>
        <h1>Setor botol PET,<br><span>naik level!</span></h1>
        <p>Jadikan kebiasaan membuang botol plastik sebagai petualangan. Setor di booth kantin, kumpulkan poin, naikkan level, rebut puncak leaderboard, dan tukarkan reward.</p>
        <div class="actions">
            <a class="btn btn-pulse" href="<?= url('bq_register.php') ?>">Mulai Quest</a>
            <a class="btn btn-ghost" href="<?= url('bq_leaderboard.php') ?>">Lihat Leaderboard</a>
        </div>
    </div>
    <div class="hero-stage">
        <div class="hero-bottle"><?= bottle_svg(70, 'hero') ?></div>
        <span class="pts p1">+1.000</span>
        <span class="pts p2">Lv. UP!</span>
        <span class="pts p3">+550</span>
    </div>
</section>

<section class="grid grid-3">
    <div class="stat c2"><div class="label">Botol terkumpul</div><div class="value" data-count="<?= (int)$totals['bottles'] ?>"><?= num($totals['bottles']) ?></div></div>
    <div class="stat c4"><div class="label">Pemain aktif</div><div class="value" data-count="<?= (int)$totals['donors'] ?>"><?= num($totals['donors']) ?></div></div>
    <div class="stat c3"><div class="label">Target reward</div><div class="value"><span data-count="<?= REWARD_TARGET ?>" data-suffix=" poin"><?= num(REWARD_TARGET) ?> poin</span></div></div>
</section>

<section class="card" style="margin-top:28px">
    <h2>Cara bermain</h2>
    <div class="steps">
        <div class="step"><h3>Buat karakter (akun)</h3><p>Mahasiswa mendaftar dengan nama dan NIM. Dosen, petugas kebersihan, dan civitas lainnya memakai NIP atau nomor induk pekerja.</p></div>
        <div class="step"><h3>Setor di booth</h3><p>Bawa botol PET ke booth di kantin kampus dan serahkan kepada admin atau petugas pengelola.</p></div>
        <div class="step"><h3>Botol diproses &amp; dicatat</h3><p>Botol diproses dengan prototipe alat, lalu admin mencatat ukuran dan jumlahnya ke akunmu.</p></div>
        <div class="step"><h3>Naik level &amp; rebut peringkat</h3><p>Tiap 1.000 poin kamu naik level. Lima botol 600 ml setara <?= num(REWARD_TARGET) ?> poin, yaitu target reward. Pantau posisimu, jangan sampai disalip!</p></div>
    </div>
</section>
<?php require __DIR__ . '/bq_includes/footer.php'; ?>
