<?php
require_once __DIR__ . '/../bq_includes/config.php';
require_admin();

$stats = $pdo->query("
    SELECT
        (SELECT COUNT(*) FROM users WHERE role='user') AS users,
        (SELECT COALESCE(SUM(quantity),0) FROM deposits) AS bottles,
        (SELECT COALESCE(SUM(points),0) FROM deposits) AS points,
        (SELECT COUNT(*) FROM deposits) AS deposits
")->fetch();

$recent = $pdo->query("
    SELECT d.*, u.name, u.identity_number, s.label
    FROM deposits d
    JOIN users u ON u.id = d.user_id
    JOIN bottle_sizes s ON s.id = d.size_id
    ORDER BY d.created_at DESC, d.id DESC LIMIT 8
")->fetchAll();

$pageTitle = 'Dashboard Admin';
require __DIR__ . '/../bq_includes/header.php';
?>
<h1 class="page-title">Dashboard Admin</h1>
<p class="page-sub">Halo, <?= e($_SESSION['name']) ?>. Ringkasan program BottleQuest.</p>

<section class="grid grid-3">
    <div class="stat c1"><div class="label">Pengguna terdaftar</div><div class="value"><?= num($stats['users']) ?></div></div>
    <div class="stat c2"><div class="label">Total botol</div><div class="value"><?= num($stats['bottles']) ?></div></div>
    <div class="stat c3"><div class="label">Total poin dibagikan</div><div class="value"><?= num($stats['points']) ?></div></div>
    <div class="stat c4"><div class="label">Transaksi setoran</div><div class="value"><?= num($stats['deposits']) ?></div></div>
</section>

<div class="card" style="margin-top:24px">
    <h2>Aksi cepat</h2>
    <a class="btn" href="<?= url('bq_admin/bq_deposit.php') ?>">+ Input Setoran Botol</a>
    <a class="btn btn-lime" href="<?= url('bq_admin/bq_users.php') ?>">Lihat Data Pengguna</a>
</div>

<div class="card">
    <h2>Setoran terbaru</h2>
    <?php if (!$recent): ?>
        <p class="empty">Belum ada setoran.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Ukuran</th><th class="num">Jumlah</th><th class="num">Poin</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= e(date('d M Y, H:i', strtotime($r['created_at']))) ?></td>
                    <td><?= e($r['name']) ?> <small>(<?= e($r['identity_number']) ?>)</small></td>
                    <td><?= e($r['label']) ?></td>
                    <td class="num"><?= num($r['quantity']) ?></td>
                    <td class="num"><strong>+<?= num($r['points']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../bq_includes/footer.php'; ?>
