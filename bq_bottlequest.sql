-- BottleQuest database (nama DB: bq_bottlequest)
-- Import lewat phpMyAdmin atau: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS bq_bottlequest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bq_bottlequest;

DROP TABLE IF EXISTS deposits;
DROP TABLE IF EXISTS bottle_sizes;
DROP TABLE IF EXISTS rewards;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    identity_type   ENUM('NIM','NIP','LAINNYA') NOT NULL DEFAULT 'NIM',
    identity_number VARCHAR(30)  NOT NULL UNIQUE,
    category        ENUM('mahasiswa','dosen','petugas','lainnya') NOT NULL DEFAULT 'mahasiswa',
    username        VARCHAR(30)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('user','admin') NOT NULL DEFAULT 'user',
    total_points    INT UNSIGNED NOT NULL DEFAULT 0,
    last_seen_rank  INT UNSIGNED NULL DEFAULT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE bottle_sizes (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label             VARCHAR(50) NOT NULL,
    volume_ml         INT UNSIGNED NOT NULL,
    points_per_bottle INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE deposits (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    size_id    INT UNSIGNED NOT NULL,
    quantity   INT UNSIGNED NOT NULL,
    points     INT UNSIGNED NOT NULL,
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (size_id)    REFERENCES bottle_sizes(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE rewards (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    points_required INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

-- Poin: 5 botol 600 ml = 5.000 poin  =>  600 ml = 1.000 poin (sekitar 1,67 poin / ml)
INSERT INTO bottle_sizes (label, volume_ml, points_per_bottle) VALUES
('330 ml',  330,  550),
('600 ml',  600, 1000),
('1.500 ml', 1500, 2500);

INSERT INTO rewards (name, description, points_required) VALUES
('Reward Utama BottleQuest', 'Kumpulkan 5.000 poin (setara 5 botol PET 600 ml) untuk menukarkan reward di booth BottleQuest.', 5000);

-- Akun admin default  ->  username: admin | password: admin123  (SEGERA GANTI!)
INSERT INTO users (name, identity_type, identity_number, category, username, password, role) VALUES
('Administrator', 'LAINNYA', 'ADMIN001', 'lainnya', 'admin', '$2y$10$1xnWVWJQBQLeraAoT2JQj.D83lYZ5bVSWXzXp5X6eLjBa2NkvfM6O', 'admin');
