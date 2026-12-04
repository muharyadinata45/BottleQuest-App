<?php
require_once __DIR__ . '/bq_includes/config.php';
require_login();
if (is_admin()) redirect('bq_admin/bq_dashboard.php');

$user = current_user($pdo);
if (!$user) { session_destroy(); redirect('bq_login.php'); }

$points  = (int)$user['total_points'];
$percent = min(100, (int)round($points / REWARD_TARGET * 100));
$lv      = level_info($points);

$st = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM deposits WHERE user_id = ?');
$st->execute([$user['id']]);
$bottles = (int)$st->fetchColumn();

/* ---------- Peringkat & notifikasi perubahan ---------- */
$rank = user_rank($pdo, $user);
$totalPlayers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user' AND total_points > 0")->fetchColumn();

$event = null; // ['type' => enter|up|down, 'from' => ?int, 'to' => int, 'diff' => int]
if ($rank !== null) {
    $last = $user['last_seen_rank'] !== null ? (int)$user['last_seen_rank'] : null;
    if ($last === null) {
        $event = ['type' => 'enter', 'from' => null, 'to' => $rank, 'diff' => 0];
    } elseif ($rank < $last) {
        $event = ['type' => 'up', 'from' => $last, 'to' => $rank, 'diff' => $last - $rank];
    } elseif ($rank > $last) {
        $event = ['type' => 'down', 'from' => $last, 'to' => $rank, 'diff' => $rank - $last];
    }
    if ($last !== $rank) {
        $pdo->prepare('UPDATE users SET last_seen_rank = ? WHERE id = ?')->execute([$rank, $user['id']]);
    }
}

/* ---------- Data lain ---------- */
$rewards = $pdo->query('SELECT * FROM rewards ORDER BY points_required ASC')->fetchAll();

$st = $pdo->prepare("
    SELECT d.*, s.label
    FROM deposits d JOIN bottle_sizes s ON s.id = d.size_id
    WHERE d.user_id = ? ORDER BY d.created_at DESC, d.id DESC LIMIT 50
");
$st->execute([$user['id']]);
$history = $st->fetchAll();

$badges = [
    ['🥤', 'Setoran Pertama', 'Setor botol pertamamu', $bottles >= 1],
    ['♻️', 'Pemungut 5', 'Setor 5 botol', $bottles >= 5],
    ['🔥', 'Pemungut 10', 'Setor 10 botol', $bottles >= 10],
    ['⭐', 'Level 2', 'Capai 1.000 poin', $points >= 1000],
    ['🏆', 'Top 3', 'Masuk 3 besar leaderboard', $rank !== null && $rank <= 3],
    ['🎁', 'Reward Terbuka', 'Capai ' . num(REWARD_TARGET) . ' poin', $points >= REWARD_TARGET],
];
$badgeOn = count(array_filter($badges, fn($b) => $b[3]));

$pageTitle = 'Profil & Reward';
require __DIR__ . '/bq_includes/header.php';
?>

<?php if ($event): ?>
<div class="modal-overlay" id="rankModal" data-type="<?= e($event['type']) ?>" onclick="if(event.target===this)this.remove();">
    <div class="modal-card <?= $event['type'] === 'down' ? 'down' : '' ?>">
        <?php if ($event['type'] === 'enter'): ?>
            <span class="big-emoji">🎉</span>
            <h2>Kamu masuk Leaderboard!</h2>
            <p>Setoran pertamamu langsung membawamu ke peringkat:</p>
            <div class="rank-change"><span class="to">#<?= $event['to'] ?></span></div>
            <p>dari <?= num($totalPlayers) ?> pemain. Terus setor untuk naik!</p>
        <?php elseif ($event['type'] === 'up'): ?>
            <span class="big-emoji">🚀</span>
            <h2>Kamu naik <?= $event['diff'] ?> peringkat!</h2>
            <div class="rank-change">
                <span class="from">#<?= $event['from'] ?></span>
                <span class="arrow">➜</span>
                <span class="to">#<?= $event['to'] ?></span>
            </div>
            <p><?= $event['to'] === 1 ? 'Kamu sekarang di PUNCAK leaderboard! 👑' : 'Keren! Terus setor botol untuk mengejar posisi di atasmu.' ?></p>
        <?php else: ?>
            <span class="big-emoji">😮</span>
            <h2>Kamu tergeser <?= $event['diff'] ?> peringkat!</h2>
            <div class="rank-change">
                <span class="from">#<?= $event['from'] ?></span>
                <span class="arrow">➜</span>
                <span class="to">#<?= $event['to'] ?></span>
            </div>
            <p>Ada pemain lain yang menyalipmu. Setor botol lagi untuk merebut posisimu kembali!</p>
        <?php endif; ?>
        <button type="button" class="btn" data-close style="margin-top:18px" onclick="var m=document.getElementById('rankModal');if(m)m.remove();">
            <?= $event['type'] === 'down' ? 'Siap balas dendam!' : 'Lanjut!' ?>
        </button>
    </div>
</div>
<?php endif; ?>

<div class="profile-head">
    <div class="avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></div>
    <div>
        <h1 class="page-title" style="margin:0"><?= e($user['name']) ?></h1>
        <span class="level-badge">Lv. <?= $lv['level'] ?> &middot; <?= e($lv['title']) ?></span>
        <span class="badge"><?= e(category_label($user['category'])) ?></span>
        <span class="badge"><?= e($user['identity_type'] === 'LAINNYA' ? 'No. Induk' : $user['identity_type']) ?>: <?= e($user['identity_number']) ?></span>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2>Total poin</h2>
        <div class="bottle-panel">
            <?= bottle_svg($percent, 'me') ?>
            <div>
                <div class="big-points" data-count="<?= $points ?>"><?= num($points) ?></div>
                <div class="progress"><div style="width: <?= $percent ?>%"></div></div>
                <p><?= $percent ?>% menuju reward (<?= num(REWARD_TARGET) ?> poin)</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Peringkat</h2>
        <?php if ($rank === null): ?>
            <p>Kamu belum masuk leaderboard. Setor botol pertamamu di booth kantin untuk mulai mendaki! 🚀</p>
        <?php else: ?>
            <div class="rank-tile">
                <div class="rank-num">#<?= $rank ?></div>
                <div>
                    <p>dari <?= num($totalPlayers) ?> pemain</p>
                    <?php if ($event && $event['type'] === 'up'): ?><span class="trend up">▲ naik <?= $event['diff'] ?></span>
                    <?php elseif ($event && $event['type'] === 'down'): ?><span class="trend down">▼ turun <?= $event['diff'] ?></span>
                    <?php elseif ($event && $event['type'] === 'enter'): ?><span class="trend new">NEW</span><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <h3 style="margin-top:18px;font-size:1rem">Level <?= $lv['level'] ?> &rarr; <?= $lv['level'] + 1 ?></h3>
        <div class="xp-bar"><div style="width: <?= $lv['pct'] ?>%"></div></div>
        <small><?= num($lv['xp']) ?> / <?= num($lv['next']) ?> XP</small>
    </div>
</div>

<div class="card">
    <h2>Badge (<?= $badgeOn ?>/<?= count($badges) ?>)</h2>
    <div class="badges">
        <?php foreach ($badges as $b): ?>
            <div class="badge-item <?= $b[3] ? 'on' : 'off' ?>">
                <span class="ico"><?= $b[0] ?></span>
                <strong><?= e($b[1]) ?></strong>
                <small><?= e($b[2]) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <h2>Reward</h2>
    <?php foreach ($rewards as $rw):
        $need = max(0, $rw['points_required'] - $points);
    ?>
        <div class="reward-item">
            <div>
                <strong>🎁 <?= e($rw['name']) ?></strong>
                <p style="font-size:.9rem"><?= e($rw['description']) ?></p>
            </div>
            <?php if ($need === 0): ?>
                <span class="badge" style="background:var(--verveine)">Tercapai! Klaim di booth</span>
            <?php else: ?>
                <span class="badge"><?= num($need) ?> poin lagi</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <h2>Riwayat setoran</h2>
    <?php if (!$history): ?>
        <p class="empty">Belum ada setoran. Bawa botol PET-mu ke booth kantin!</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Ukuran</th><th class="num">Jumlah</th><th class="num">Poin</th></tr></thead>
            <tbody>
            <?php foreach ($history as $i => $h): ?>
                <tr class="slide" style="animation-delay:<?= min($i, 12) * 0.05 ?>s">
                    <td><?= e(date('d M Y, H:i', strtotime($h['created_at']))) ?></td>
                    <td><?= e($h['label']) ?></td>
                    <td class="num"><?= num($h['quantity']) ?></td>
                    <td class="num"><strong>+<?= num($h['points']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/bq_includes/footer.php'; ?>
