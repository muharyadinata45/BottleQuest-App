<?php
require_once __DIR__ . '/../bq_includes/config.php';
require_admin();

$users = $pdo->query("SELECT id, name, identity_number, category FROM users WHERE role='user' ORDER BY name ASC")->fetchAll();
$sizes = $pdo->query("SELECT * FROM bottle_sizes ORDER BY volume_ml ASC")->fetchAll();
$sizeMap = [];
foreach ($sizes as $s) $sizeMap[(int)$s['id']] = $s;

$error = '';
$old = ['user_id' => '', 'size_id' => '', 'quantity' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['user_id']  = (int)($_POST['user_id'] ?? 0);
    $old['size_id']  = (int)($_POST['size_id'] ?? 0);
    $old['quantity'] = (int)($_POST['quantity'] ?? 0);

    $userExists = false;
    foreach ($users as $u) if ((int)$u['id'] === $old['user_id']) $userExists = true;

    if (!csrf_check()) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } elseif (!$userExists || !isset($sizeMap[$old['size_id']]) || $old['quantity'] < 1 || $old['quantity'] > 500) {
        $error = 'Data Setoran Tidak Valid. Periksa akun, ukuran botol, dan jumlah (1-500).';
    } else {
        $points = $sizeMap[$old['size_id']]['points_per_bottle'] * $old['quantity'];
        try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO deposits (user_id, size_id, quantity, points, created_by) VALUES (?,?,?,?,?)')
                ->execute([$old['user_id'], $old['size_id'], $old['quantity'], $points, $_SESSION['user_id']]);
            $pdo->prepare('UPDATE users SET total_points = total_points + ? WHERE id = ?')
                ->execute([$points, $old['user_id']]);
            $pdo->commit();
            flash('success', 'Setoran Berhasil Disimpan. +' . num($points) . ' poin ditambahkan.');
            redirect('bq_admin/bq_deposit.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Terjadi kesalahan saat menyimpan setoran.';
        }
    }
}

$recent = $pdo->query("
    SELECT d.*, u.name, s.label
    FROM deposits d JOIN users u ON u.id = d.user_id JOIN bottle_sizes s ON s.id = d.size_id
    ORDER BY d.created_at DESC, d.id DESC LIMIT 10
")->fetchAll();

$pageTitle = 'Input Setoran';
require __DIR__ . '/../bq_includes/header.php';
?>
<h1 class="page-title">Input Setoran Botol PET</h1>
<p class="page-sub">Pilih akun pengguna, ukuran botol, dan jumlah. Poin dihitung otomatis.</p>

<div class="grid grid-2">
    <div class="card">
        <h2>Form setoran</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if (!$users): ?>
            <p class="empty">Belum ada pengguna terdaftar.</p>
        <?php else: ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="user_id">Akun pengguna</label>
                <select id="user_id" name="user_id" required>
                    <option value="">-- Pilih pengguna --</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= $old['user_id'] == $u['id'] ? 'selected' : '' ?>>
                            <?= e($u['name']) ?> (<?= e($u['identity_number']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="field">
                    <label for="size_id">Ukuran botol</label>
                    <select id="size_id" name="size_id" required>
                        <?php foreach ($sizes as $s): ?>
                            <option value="<?= $s['id'] ?>" data-points="<?= $s['points_per_bottle'] ?>"
                                <?= $old['size_id'] == $s['id'] || (!$old['size_id'] && $s['volume_ml'] == 600) ? 'selected' : '' ?>>
                                <?= e($s['label']) ?> &mdash; <?= num($s['points_per_bottle']) ?> poin
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="quantity">Jumlah botol</label>
                    <input id="quantity" type="number" name="quantity" min="1" max="500" value="<?= (int)$old['quantity'] ?>" required>
                </div>
            </div>
            <div class="preview">Poin yang akan diberikan: <span id="pointPreview">0</span></div>
            <button class="btn btn-block" type="submit">Simpan Setoran</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="card" style="margin-top:0">
        <h2>Tabel poin</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Ukuran</th><th class="num">Poin / botol</th></tr></thead>
                <tbody>
                <?php foreach ($sizes as $s): ?>
                    <tr><td><?= e($s['label']) ?></td><td class="num"><?= num($s['points_per_bottle']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:12px;font-size:.88rem">Acuan: 5 botol 600 ml = <?= num(REWARD_TARGET) ?> poin (target reward).</p>
    </div>
</div>

<div class="card">
    <h2>10 setoran terakhir</h2>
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
                    <td><?= e($r['name']) ?></td>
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
<script>
const sizeSel = document.getElementById('size_id');
const qty = document.getElementById('quantity');
const out = document.getElementById('pointPreview');
function calc() {
    if (!sizeSel) return;
    const p = parseInt(sizeSel.selectedOptions[0].dataset.points || 0, 10);
    const q = parseInt(qty.value || 0, 10);
    out.textContent = (p * q).toLocaleString('id-ID');
}
if (sizeSel) { sizeSel.addEventListener('change', calc); qty.addEventListener('input', calc); calc(); }
</script>
<?php require __DIR__ . '/../bq_includes/footer.php'; ?>
