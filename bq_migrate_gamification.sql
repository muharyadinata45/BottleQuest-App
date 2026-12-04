-- Jalankan SEKALI di database bq_bottlequest yang sudah ada (phpMyAdmin > tab SQL)
USE bq_bottlequest;
ALTER TABLE users ADD COLUMN last_seen_rank INT UNSIGNED NULL DEFAULT NULL;
