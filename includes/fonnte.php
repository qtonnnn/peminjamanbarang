<?php
// Konfigurasi dan helper integrasi WhatsApp Gateway Fonnte (https://fonnte.com).

declare(strict_types=1);

define('FONNTE_API_URL', 'https://api.fonnte.com/send');
define('FONNTE_TOKEN', getenv('FONNTE_TOKEN') ?: 'U9QFjYdSLLtFxRhCwvSW');
define('FONNTE_ADMIN_PHONE', getenv('FONNTE_ADMIN_PHONE') ?: '085800270640');

function fonnte_is_configured(): bool
{
    $token = trim((string) FONNTE_TOKEN);
    return $token !== '' && $token !== 'ISI_TOKEN_FONNTE_ANDA';
}

function fonnte_normalize_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if ($digits === '') {
        return '';
    }
    if (str_starts_with($digits, '0')) {
        return '62' . substr($digits, 1);
    }
    if (str_starts_with($digits, '62')) {
        return $digits;
    }
    return '62' . $digits;
}

function fonnte_format_date_id(string $isoDate): string
{
    $ts = strtotime($isoDate);
    if ($ts === false) {
        return $isoDate;
    }
    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $day = (int) date('j', $ts);
    $month = $months[(int) date('n', $ts)] ?? date('m', $ts);
    $year = date('Y', $ts);
    return "{$day} {$month} {$year}";
}

function fonnte_build_reminder_message(array $entry, string $today): string
{
    $owner = (string) ($entry['owner'] ?? '');
    $phone = (string) ($entry['phone'] ?? '');
    $waNumber = fonnte_normalize_phone($phone);
    $name = (string) ($entry['name'] ?? '');
    $quantity = (int) ($entry['quantity'] ?? 1);
    $borrowDate = fonnte_format_date_id((string) ($entry['borrow_date'] ?? ''));
    $returnDateRaw = (string) ($entry['return_date'] ?? '');
    $returnDate = fonnte_format_date_id($returnDateRaw);

    $statusLine = 'Rencana pengembalian: ' . $returnDate . '.';
    if ($returnDateRaw !== '' && $returnDateRaw < $today) {
        $daysLate = (int) round((strtotime($today) - strtotime($returnDateRaw)) / 86400);
        $statusLine = "Status: *Terlambat {$daysLate} hari* (jadwal kembali: {$returnDate}).";
    } elseif ($returnDateRaw === $today) {
        $statusLine = "Status: *Jatuh tempo hari ini* ({$returnDate}).";
    }

    $lines = [
        '*Pengingat Admin — Pengembalian Barang*',
        '',
        "• Barang: *{$name}* ({$quantity} unit)",
        "• Pemilik/Peminjam: *{$owner}*",
        "• No. WA/Telp: {$phone}",
        "• Tanggal pinjam: {$borrowDate}",
        "• {$statusLine}",
    ];

    $purpose = trim((string) ($entry['purpose'] ?? ''));
    if ($purpose !== '') {
        $lines[] = "• Keperluan: {$purpose}";
    }

    if ($waNumber !== '') {
        $lines[] = "• Chat pemilik: https://wa.me/{$waNumber}";
    }

    $lines[] = '';
    $lines[] = 'Mohon admin menghubungi pemilik barang tersebut untuk konfirmasi pengembalian.';

    return implode("\n", $lines);
}

function fonnte_send(string $target, string $message): array
{
    if (!fonnte_is_configured()) {
        return [
            'ok' => false,
            'error' => 'Token Fonnte belum diatur. Isi FONNTE_TOKEN di includes/fonnte.php.',
            'response' => null,
        ];
    }

    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'error' => 'Ekstensi PHP cURL tidak aktif.',
            'response' => null,
        ];
    }

    $normalized = fonnte_normalize_phone($target);
    if ($normalized === '') {
        return [
            'ok' => false,
            'error' => 'Nomor WhatsApp tujuan tidak valid.',
            'response' => null,
        ];
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => FONNTE_API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => [
            'target' => $normalized,
            'message' => $message,
            'countryCode' => '62',
        ],
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . FONNTE_TOKEN,
        ],
    ]);

    $raw = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false) {
        return [
            'ok' => false,
            'error' => 'Gagal menghubungi server Fonnte: ' . $curlErr,
            'response' => null,
        ];
    }

    $decoded = json_decode((string) $raw, true);
    $statusOk = is_array($decoded) && !empty($decoded['status']);
    if ($httpCode >= 400 || !$statusOk) {
        $reason = is_array($decoded)
            ? (string) ($decoded['reason'] ?? $decoded['detail'] ?? $decoded['message'] ?? 'Permintaan ditolak Fonnte.')
            : 'Respon Fonnte tidak valid (HTTP ' . $httpCode . ').';
        return [
            'ok' => false,
            'error' => $reason,
            'response' => is_array($decoded) ? $decoded : ['raw' => $raw],
        ];
    }

    return [
        'ok' => true,
        'error' => null,
        'response' => $decoded,
    ];
}

function ensure_reminder_column(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $stmt = $pdo->query("SHOW COLUMNS FROM `borrow_entries` LIKE 'last_reminded_at'");
    if (!$stmt->fetch()) {
        $pdo->exec('ALTER TABLE `borrow_entries` ADD COLUMN `last_reminded_at` DATETIME DEFAULT NULL AFTER `returned_date`');
    }
    $checked = true;
}

function fonnte_remind_entry(PDO $pdo, array $entry): array
{
    ensure_reminder_column($pdo);
    if (!empty($entry['returned_date'])) {
        return ['ok' => false, 'error' => 'Barang sudah dikembalikan.', 'entry' => $entry];
    }

    $adminPhone = trim((string) FONNTE_ADMIN_PHONE);
    if ($adminPhone === '') {
        return ['ok' => false, 'error' => 'Nomor WhatsApp admin (FONNTE_ADMIN_PHONE) belum diatur di includes/fonnte.php.', 'entry' => $entry];
    }

    $today = date('Y-m-d');
    $message = fonnte_build_reminder_message($entry, $today);
    $res = fonnte_send($adminPhone, $message);
    if (!$res['ok']) {
        return ['ok' => false, 'error' => $res['error'], 'entry' => $entry];
    }

    $stmt = $pdo->prepare('UPDATE `borrow_entries` SET `last_reminded_at` = NOW() WHERE `id` = ?');
    $stmt->execute([(int) $entry['id']]);

    $fresh = $pdo->prepare('SELECT * FROM `borrow_entries` WHERE `id` = ?');
    $fresh->execute([(int) $entry['id']]);

    return ['ok' => true, 'error' => null, 'entry' => $fresh->fetch() ?: $entry, 'response' => $res['response']];
}

function fonnte_remind_due_entries(PDO $pdo, bool $force = false): array
{
    ensure_reminder_column($pdo);
    if (!fonnte_is_configured()) {
        return [
            'ok' => false,
            'error' => 'Token Fonnte belum diatur. Isi FONNTE_TOKEN di includes/fonnte.php.',
            'totalDue' => 0,
            'sent' => 0,
            'skipped' => 0,
            'failed' => 0,
            'results' => [],
        ];
    }

    $adminPhone = trim((string) FONNTE_ADMIN_PHONE);
    if ($adminPhone === '') {
        return [
            'ok' => false,
            'error' => 'Nomor WhatsApp admin (FONNTE_ADMIN_PHONE) belum diatur di includes/fonnte.php.',
            'totalDue' => 0,
            'sent' => 0,
            'skipped' => 0,
            'failed' => 0,
            'results' => [],
        ];
    }

    $today = date('Y-m-d');
    $stmt = $pdo->prepare(
        'SELECT * FROM `borrow_entries`
         WHERE `returned_date` IS NULL AND `return_date` <= ?
         ORDER BY `return_date` ASC, `id` ASC'
    );
    $stmt->execute([$today]);
    $dueEntries = $stmt->fetchAll();

    $pendingEntries = [];
    $skipped = 0;
    $results = [];

    foreach ($dueEntries as $entry) {
        $lastReminded = (string) ($entry['last_reminded_at'] ?? '');
        if (!$force && $lastReminded !== '' && substr($lastReminded, 0, 10) === $today) {
            $skipped++;
            $results[] = [
                'id' => (int) $entry['id'],
                'name' => $entry['name'],
                'owner' => $entry['owner'],
                'status' => 'skipped',
                'reason' => 'Sudah dilaporkan ke admin hari ini',
            ];
            continue;
        }
        $pendingEntries[] = $entry;
    }

    if (count($pendingEntries) === 0) {
        return [
            'ok' => true,
            'error' => null,
            'totalDue' => count($dueEntries),
            'sent' => 0,
            'skipped' => $skipped,
            'failed' => 0,
            'results' => $results,
        ];
    }

    $itemLines = [];
    foreach ($pendingEntries as $idx => $entry) {
        $num = $idx + 1;
        $returnDateRaw = (string) $entry['return_date'];
        $returnDate = fonnte_format_date_id($returnDateRaw);
        $statusText = $returnDateRaw < $today
            ? 'Terlambat ' . ((int) round((strtotime($today) - strtotime($returnDateRaw)) / 86400)) . ' hari'
            : 'Jatuh tempo hari ini';
        $waNumber = fonnte_normalize_phone((string) $entry['phone']);
        $waLink = $waNumber !== '' ? " (https://wa.me/{$waNumber})" : '';

        $itemLines[] = "{$num}. *{$entry['name']}* ({$entry['quantity']} unit)\n"
            . "   Pemilik: {$entry['owner']} · {$entry['phone']}{$waLink}\n"
            . "   Jadwal: {$returnDate} ({$statusText})";
    }

    $summary = "*Pengingat Admin — Barang Jatuh Tempo (" . fonnte_format_date_id($today) . ")*\n"
        . "Total perlu ditindaklanjuti: " . count($pendingEntries) . " catatan\n\n"
        . implode("\n\n", $itemLines) . "\n\n"
        . "Mohon admin menghubungi pemilik barang terkait.";

    $res = fonnte_send($adminPhone, $summary);
    if (!$res['ok']) {
        foreach ($pendingEntries as $entry) {
            $results[] = [
                'id' => (int) $entry['id'],
                'name' => $entry['name'],
                'owner' => $entry['owner'],
                'status' => 'failed',
                'reason' => $res['error'],
            ];
        }
        return [
            'ok' => false,
            'error' => $res['error'],
            'totalDue' => count($dueEntries),
            'sent' => 0,
            'skipped' => $skipped,
            'failed' => count($pendingEntries),
            'results' => $results,
        ];
    }

    $updateStmt = $pdo->prepare('UPDATE `borrow_entries` SET `last_reminded_at` = NOW() WHERE `id` = ?');
    foreach ($pendingEntries as $entry) {
        $updateStmt->execute([(int) $entry['id']]);
        $results[] = [
            'id' => (int) $entry['id'],
            'name' => $entry['name'],
            'owner' => $entry['owner'],
            'status' => 'sent',
        ];
    }

    return [
        'ok' => true,
        'error' => null,
        'totalDue' => count($dueEntries),
        'sent' => count($pendingEntries),
        'skipped' => $skipped,
        'failed' => 0,
        'results' => $results,
        'response' => $res['response'],
    ];
}
