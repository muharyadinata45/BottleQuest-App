<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function num($n): string { return number_format((int)$n, 0, ',', '.'); }

function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function is_admin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }

function current_user(PDO $pdo): ?array {
    if (!is_logged_in()) return null;
    $st = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([$_SESSION['user_id']]);
    return $st->fetch() ?: null;
}

function require_login(): void {
    if (!is_logged_in()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('bq_login.php');
    }
}

function require_admin(): void {
    require_login();
    if (!is_admin()) {
        flash('error', 'Halaman ini khusus admin.');
        redirect('bq_profile.php');
    }
}

function category_label(string $c): string {
    return ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'petugas' => 'Petugas Kebersihan', 'lainnya' => 'Civitas Lainnya'][$c] ?? $c;
}

/* ===================== GAME HELPERS ===================== */

// Peringkat user (null jika belum punya poin). Urutan sama dengan leaderboard.
function user_rank(PDO $pdo, array $user): ?int {
    if ((int)$user['total_points'] <= 0) return null;
    $st = $pdo->prepare("
        SELECT COUNT(*) + 1 FROM users
        WHERE role = 'user' AND total_points > 0
          AND (total_points > ? OR (total_points = ? AND name < ?))
    ");
    $st->execute([$user['total_points'], $user['total_points'], $user['name']]);
    return (int)$st->fetchColumn();
}

// Level: tiap 1.000 poin naik 1 level
function level_info(int $points): array {
    $titles = ['Pemula Botol', 'Pemungut Handal', 'Pejuang Eco', 'Pahlawan Kampus', 'Legenda Daur Ulang'];
    $level = intdiv($points, 1000) + 1;
    $xp = $points % 1000;
    return [
        'level' => $level,
        'title' => $titles[min($level - 1, count($titles) - 1)],
        'xp'    => $xp,
        'next'  => 1000,
        'pct'   => (int)round($xp / 10),
    ];
}

// Botol SVG beranimasi (air naik sesuai persen)
function bottle_svg(float $percent, string $uid = 'b'): string {
    $percent = max(0, min(100, $percent));
    $y = round(210 - 150 * $percent / 100, 1);
    $body = 'M42 18 H58 V40 C58 54 78 62 78 84 V192 A12 12 0 0 1 66 204 H34 A12 12 0 0 1 22 192 V84 C22 62 42 54 42 40 Z';
    $uid = preg_replace('/[^a-z0-9]/i', '', $uid);
    return '<svg class="bottle-svg" viewBox="0 0 100 210" role="img" aria-label="Botol terisi ' . (int)$percent . ' persen">'
        . '<defs><clipPath id="clip-' . $uid . '"><path d="' . $body . '"/></clipPath>'
        . '<linearGradient id="grad-' . $uid . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#35C8B4"/><stop offset="1" stop-color="#A4CF4A"/></linearGradient></defs>'
        . '<path d="' . $body . '" fill="rgba(255,255,255,.65)"/>'
        . '<g clip-path="url(#clip-' . $uid . ')"><g class="water-level" style="--y:' . $y . 'px">'
        . '<g class="wave"><path d="M-100 0 q25 -10 50 0 t50 0 t50 0 t50 0 t50 0 t50 0 V230 H-100 Z" fill="url(#grad-' . $uid . ')"/></g>'
        . '<circle class="bubble b1" cx="38" cy="60" r="4"/><circle class="bubble b2" cx="58" cy="80" r="3"/><circle class="bubble b3" cx="48" cy="40" r="5"/>'
        . '</g></g>'
        . '<path d="' . $body . '" fill="none" stroke="#0F3D36" stroke-width="4" stroke-linejoin="round"/>'
        . '<rect x="39" y="4" width="22" height="14" rx="4" fill="#0F3D36"/>'
        . '<path d="M32 90 C30 110 30 140 32 170" stroke="#fff" stroke-width="4" stroke-linecap="round" fill="none" opacity=".7"/>'
        . '</svg>';
}
