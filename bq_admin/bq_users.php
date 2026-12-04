<?php
require_once __DIR__ . '/../bq_includes/config.php';
require_admin();

$q = trim($_GET['q'] ?? '');

$sql = "
    SELECT u.*, COALESCE(SUM(d.quantity),0) AS bottles
    FROM users u
    LEFT JOIN deposits d ON d.user_id = u.id
    WHERE u.role = 'user'
";
$params = [];
if ($q !== '') {
    $sql .= " AND (u.name LIKE ? OR u.identity_number LIKE ? OR u.username LIKE ?)";
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}
$sql .= " GROUP BY u.id ORDER BY u.created_at DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$users = $st->fetchAll();

$pageTitle = 'Data Pengguna';
require __DIR__ . '/../bq_includes/header.php';
?>
<h1 class="page-title">Data Pengguna</h1>
<p class="page-sub">Daftar akun civitas akademika yang terdaftar.</p>

<div class="card">
    <form method="get" class="row" style="grid-template-columns:1fr auto; margin-bottom:18px">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama, NIM/NIP, atau username..."
               style="padding:12px 16px;border-radius:14px;border:2px solid transparent;font:inherit">
        <button class="btn" type="submit">Cari</button>
    </form>

    <?php if (!$users): ?>
        <p class="empty">Tidak ada pengguna ditemukan.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nama</th><th>Kategori</th><th>NIM / NIP</th><th>Username</th><th class="num">Botol</th><th class="num">Poin</th><th>Terdaftar</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($u['name']) ?></td>
                    <td><span class="badge"><?= e(category_label($u['category'])) ?></span></td>
                    <td><?= e($u['identity_number']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td class="num"><?= num($u['bottles']) ?></td>
                    <td class="num"><strong><?= num($u['total_points']) ?></strong></td>
                    <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p style="margin-top:12px;font-size:.85rem">Total: <?= count($users) ?> pengguna</p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../bq_includes/footer.php'; ?>
