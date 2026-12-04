# BottleQuest

Website pengumpulan botol PET kampus (PHP + MySQL, tanpa framework).
Semua nama file/folder/database diberi awalan `bq_` supaya tidak bentrok dengan project lain.

## Cara menjalankan (XAMPP / Laragon)
1. Salin folder `bq_app` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache + MySQL.
3. Di phpMyAdmin, import `bq_bottlequest.sql` (otomatis membuat database `bq_bottlequest`).
   - Kalau sudah punya database versi lama: jalankan `bq_migrate_gamification.sql`, lalu ganti nama DB di config.
4. Cek `bq_includes/config.php` (DB_USER / DB_PASS) kalau MySQL punya password.
5. Buka `http://localhost/bq_app/bq_home.php`

## Akun admin default
- Username: `admin` | Password: `admin123` (segera ganti)

## Struktur
- `bq_home.php`, `bq_register.php`, `bq_login.php`, `bq_logout.php`, `bq_leaderboard.php`, `bq_profile.php`
- `bq_admin/`: `bq_dashboard.php`, `bq_users.php`, `bq_deposit.php`
- `bq_includes/`: config, fungsi, header, footer, latar animasi login
- `bq_assets/`: CSS dan JS
