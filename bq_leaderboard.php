<?php
require_once __DIR__ . '/bq_includes/config.php';

// Peringkat berdasarkan total poin (urutan harus sama dengan user_rank())
$rows = $pdo->query("
    SELECT u.id, u.name, u.category, u.total_points,
           COALESCE(SUM(d.quantity), 0) AS bottles
    FROM users u
    LEFT JOIN deposits d ON d.user_id = u.id
    WHERE u.role = 'user' AND u.total_points > 0
    GROUP BY u.id, u.name, u.category, u.total_points
    ORDER BY u.total_points DESC, u.name ASC
    LIMIT 100
")->fetchAll();

$myId = is_logged_in() ? (int)$_SESSION['user_id'] : 0;
$top3 = array_slice($rows, 0, 3);
$rest = array_slice($rows, 3);

// Urutan tampil podium: juara 2, juara 1, juara 3
$order = [1, 0, 2];
$crowns = ['👑', '🥈', '🥉'];

$pageTitle = 'Leaderboard';
require __DIR__ . '/bq_includes/header.php';
?>
<h1 class="page-title">🏆 Leaderboard</h1>
<p class="page-sub">Siapa pahlawan botol terbaik di kampus? Peringkat berdasarkan total poin.</p>

<?php if (!$rows): ?>
    <div class="card"><p class="empty">Belum ada setoran. Jadilah yang pertama di puncak!</p></div>
<?php else: ?>
    <div class="podium">
        <?php foreach ($order as $idx):
            if (!isset($top3[$idx])) continue;
            $r = $top3[$idx];
            $pos = $idx + 1;
            $isMe = (int)$r['id'] === $myId;
        ?>
            <div class="pod p<?= $pos ?> <?= $isMe ? 'me' : '' ?>">
                <div class="who">
                    <span class="crown"><?= $crowns[$idx] ?></span>
                    <strong><?= e($r['name']) ?><?= $isMe ? ' (Kamu)' : '' ?></strong>
                    <small><?= num($r['total_points']) ?> poin &middot; <?= num($r['bottles']) ?> botol</small>
                </div>
                <div class="step-block"><?= $pos ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($rest): ?>
    <div class="card">
        <h2>Peringkat selanjutnya</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Peringkat</th><th>Nama</th><th>Kategori</th><th class="num">Botol</th><th class="num">Total Poin</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rest as $i => $r):
                    $pos = $i + 4;
                    $isMe = (int)$r['id'] === $myId;
                ?>
                    <tr class="slide <?= $isMe ? 'me' : '' ?>" style="animation-delay:<?= min($i, 15) * 0.06 ?>s">
                        <td><span class="rank"><?= $pos ?></span></td>
                        <td><?= e($r['name']) ?><?= $isMe ? ' <span class="badge">Kamu</span>' : '' ?></td>
                        <td><?= e(category_label($r['category'])) ?></td>
                        <td class="num"><?= num($r['bottles']) ?></td>
                        <td class="num"><strong><?= num($r['total_points']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/bq_includes/footer.php'; ?>
