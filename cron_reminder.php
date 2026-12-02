<?php
// Skrip CLI / Task Scheduler untuk mengirim pengingat WhatsApp Fonnte otomatis
// bagi peminjaman yang jatuh tempo hari ini atau terlambat.
// Contoh jalankan manual: php C:\xampp\htdocs\makasi\cron_reminder.php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/fonnte.php';

date_default_timezone_set('Asia/Jakarta');

try {
    $pdo = db();
    $result = fonnte_remind_due_entries($pdo, false);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
    exit($result['ok'] ? 0 : 1);
} catch (Throwable $e) {
    fwrite(STDERR, 'Error: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
