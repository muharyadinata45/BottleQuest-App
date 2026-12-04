<?php
require_once __DIR__ . '/bq_includes/config.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'bq_admin/bq_dashboard.php' : 'bq_profile.php');
}

$errors = [];
$old = ['name' => '', 'category' => 'mahasiswa', 'identity_number' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Sesi tidak valid, silakan coba lagi.';
    }

    $old['name']            = trim($_POST['name'] ?? '');
    $old['category']        = $_POST['category'] ?? 'mahasiswa';
    $old['identity_number'] = trim($_POST['identity_number'] ?? '');
    $old['username']        = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    $typeMap = ['mahasiswa' => 'NIM', 'dosen' => 'NIP', 'petugas' => 'LAINNYA', 'lainnya' => 'LAINNYA'];

    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) $errors[] = 'Nama harus 2-100 karakter.';
    if (!isset($typeMap[$old['category']])) $errors[] = 'Kategori tidak valid.';
    if (mb_strlen($old['identity_number']) < 3 || mb_strlen($old['identity_number']) > 30) $errors[] = 'Nomor identitas harus 3-30 karakter.';
    if (mb_strlen($old['username']) < 3 || mb_strlen($old['username']) > 50) $errors[] = 'Username harus 3-50 karakter.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $password2) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $st = $pdo->prepare('SELECT username, identity_number FROM users WHERE username = ? OR identity_number = ?');
        $st->execute([$old['username'], $old['identity_number']]);
        foreach ($st->fetchAll() as $row) {
            if (strcasecmp($row['username'], $old['username']) === 0) $errors[] = 'Username sudah dipakai.';
            if (strcasecmp($row['identity_number'], $old['identity_number']) === 0) $errors[] = 'Nomor identitas sudah terdaftar.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO users (name, identity_type, identity_number, category, username, password) VALUES (?,?,?,?,?,?)');
        $st->execute([
            $old['name'], $typeMap[$old['category']], $old['identity_number'],
            $old['category'], $old['username'], password_hash($password, PASSWORD_DEFAULT),
        ]);
        flash('success', 'Registrasi Berhasil! Silakan login.');
        redirect('bq_login.php');
    }
    array_unshift($errors, 'Registrasi Gagal.');
}

$pageTitle = 'Registrasi';
require __DIR__ . '/bq_includes/header.php';
?>
<?php include __DIR__ . '/bq_includes/auth_scene.php'; ?>
<div class="auth-wrap">
<div class="card form-card auth-card">
    <h2>Registrasi Akun</h2>
    <?php if ($errors): ?>
        <div class="alert alert-error"><?= implode('<br>', array_map('e', $errors)) ?></div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="<?= e($old['name']) ?>" required>
        </div>
        <div class="field">
            <label for="category">Kategori</label>
            <select id="category" name="category">
                <?php foreach (['mahasiswa', 'dosen', 'petugas', 'lainnya'] as $c): ?>
                    <option value="<?= $c ?>" <?= $old['category'] === $c ? 'selected' : '' ?>><?= e(category_label($c)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="identity_number" id="idLabel">NIM</label>
            <input id="identity_number" name="identity_number" value="<?= e($old['identity_number']) ?>" required>
            <small id="idHint">Mahasiswa memakai NIM.</small>
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" value="<?= e($old['username']) ?>" required>
            <small>Bebas, 3-50 karakter (boleh pakai spasi).</small>
        </div>
        <div class="row">
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="field">
                <label for="password2">Ulangi password</label>
                <input id="password2" type="password" name="password2" required>
            </div>
        </div>
        <button class="btn btn-block" type="submit">Daftar</button>
    </form>
    <p class="form-foot">Sudah punya akun? <a href="<?= url('bq_login.php') ?>">Login</a></p>
</div>
</div>
<script>
const cat = document.getElementById('category');
const labels = {
    mahasiswa: ['NIM', 'Mahasiswa memakai NIM.'],
    dosen: ['NIP', 'Dosen memakai Nomor Induk Pegawai (NIP).'],
    petugas: ['Nomor Induk Pekerja', 'Petugas kebersihan memakai nomor induk pekerja yang berlaku.'],
    lainnya: ['Nomor Induk', 'Civitas lainnya memakai NIP / nomor induk pekerja yang berlaku.']
};
function updateLabel() {
    const l = labels[cat.value];
    document.getElementById('idLabel').textContent = l[0];
    document.getElementById('idHint').textContent = l[1];
}
cat.addEventListener('change', updateLabel);
updateLabel();
</script>
<?php require __DIR__ . '/bq_includes/footer.php'; ?>
