<?php
require_once __DIR__ . '/bq_includes/config.php';
$_SESSION = [];
session_destroy();
session_start();
flash('info', 'Kamu sudah logout.');
redirect('bq_login.php');
