<?php
require_once __DIR__ . '/bq_includes/config.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'bq_admin/bq_dashboard.php' : 'bq_profile.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_check()) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $st->execute([$username]);
        $user = $st->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];
            redirect($user['role'] === 'admin' ? 'bq_admin/bq_dashboard.php' : 'bq_profile.php');
        }
        $error = 'Login Gagal. Username atau password salah.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/bq_includes/header.php';
?>
<?php include __DIR__ . '/bq_includes/auth_scene.php'; ?>
<div class="auth-wrap">
<div class="card form-card auth-card">
    <h2>Login BottleQuest</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" value="<?= e($username) ?>" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button class="btn btn-block" type="submit">Login</button>
    </form>
    <p class="form-foot">Belum punya akun? <a href="<?= url('bq_register.php') ?>">Daftar</a></p>
</div>
</div>
<?php require __DIR__ . '/bq_includes/footer.php'; ?>
