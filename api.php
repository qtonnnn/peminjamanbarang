<?php
// Endpoint JSON untuk seluruh halaman. Aksi dikirim lewat ?action=...

declare(strict_types=1);

require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/fonnte.php';

// php.ini XAMPP memakai Europe/Berlin; samakan dengan jam browser & MySQL (WIB).
date_default_timezone_set('Asia/Jakarta');

const QR_TOKEN_TTL_SECONDS = 7200;
const CHECKIN_FAILURE_LIMIT = 10;

header('Content-Type: application/json; charset=utf-8');

function out($data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $message, int $code = 400): void
{
    out(['error' => $message], $code);
}

function input(): array
{
    $data = json_decode((string) file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function str_req(array $in, string $key, int $maxLen): string
{
    $value = trim((string) ($in[$key] ?? ''));
    if ($value === '') {
        fail('Kolom "' . $key . '" wajib diisi.');
    }
    if (mb_strlen($value) > $maxLen) {
        fail('Kolom "' . $key . '" terlalu panjang (maksimal ' . $maxLen . ' karakter).');
    }
    return $value;
}

function str_opt(array $in, string $key, int $maxLen): string
{
    $value = trim((string) ($in[$key] ?? ''));
    if (mb_strlen($value) > $maxLen) {
        fail('Kolom "' . $key . '" terlalu panjang (maksimal ' . $maxLen . ' karakter).');
    }
    return $value;
}

function int_req(array $in, string $key): int
{
    $value = filter_var($in[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($value === false) {
        fail('Kolom "' . $key . '" harus berupa bilangan bulat minimal 1.');
    }
    return $value;
}

function id_req(array $in): int
{
    return int_req($in, 'id');
}

function date_req(array $in, string $key): string
{
    return (string) date_value($in, $key, true);
}

function date_value(array $in, string $key, bool $required): ?string
{
    $value = trim((string) ($in[$key] ?? ''));
    if ($value === '') {
        if ($required) {
            fail('Kolom "' . $key . '" wajib diisi.');
        }
        return null;
    }
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
        fail('Kolom "' . $key . '" harus berformat tanggal YYYY-MM-DD.');
    }
    return $value;
}

function time_value(array $in, string $key): string
{
    $value = trim((string) ($in[$key] ?? ''));
    if ($value === '') {
        return '';
    }
    if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $value)) {
        fail('Kolom "' . $key . '" harus berformat jam HH:MM.');
    }
    return $value;
}

function validate_time_range(string $checkIn, string $checkOut): void
{
    if ($checkIn !== '' && $checkOut !== '' && $checkOut < $checkIn) {
        fail('Jam pulang tidak boleh lebih awal dari jam datang.');
    }
}

function status_req(array $in): string
{
    $value = trim((string) ($in['status'] ?? ''));
    if (!in_array($value, ['Hadir', 'Terlambat', 'Izin', 'Tidak hadir', 'Belum dicek'], true)) {
        fail('Status kehadiran tidak dikenal.');
    }
    return $value;
}

function entry_out(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'quantity' => (int) $row['quantity'],
        'borrowDate' => $row['borrow_date'],
        'returnDate' => $row['return_date'],
        'owner' => $row['owner'],
        'phone' => $row['phone'],
        'purpose' => $row['purpose'],
        'condition' => $row['item_condition'],
        'imageUrl' => $row['image_url'],
        'returnedDate' => $row['returned_date'],
        'lastRemindedAt' => $row['last_reminded_at'] ?? null,
    ];
}

function att_out(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'date' => $row['date'],
        'session' => $row['session'],
        'nim' => $row['nim'],
        'name' => $row['name'],
        'role' => $row['role'],
        'status' => $row['status'],
        'checkIn' => $row['check_in'],
        'checkOut' => $row['check_out'],
        'note' => $row['note'],
        'selfieUrl' => $row['selfie_path'] ? $row['selfie_path'] : null,
        'environmentUrl' => $row['environment_path'] ? $row['environment_path'] : null,
    ];
}

function save_capture(string $dataUrl, string $kind, string $nim): string
{
    if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,(.+)$/s', $dataUrl, $matches)) {
        fail('Format foto ' . $kind . ' tidak valid.');
    }

    $binary = base64_decode($matches[2], true);
    if ($binary === false || strlen($binary) < 1000 || strlen($binary) > 5000000) {
        fail('Ukuran foto ' . $kind . ' tidak valid.');
    }

    $safeNim = preg_replace('/[^A-Za-z0-9_-]/', '_', $nim) ?: 'unknown';
    $directory = __DIR__ . '/uploads/attendance';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        fail('Folder penyimpanan foto tidak dapat dibuat.', 500);
    }

    $filename = $kind . '-' . $safeNim . '-' . bin2hex(random_bytes(8)) . '.jpg';
    $path = $directory . '/' . $filename;
    if (!file_put_contents($path, $binary)) {
        fail('Foto ' . $kind . ' gagal disimpan.', 500);
    }

    return 'uploads/attendance/' . $filename;
}

function checkin_rate_limit_keys(string $date, string $session): array
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    return [
        hash('sha256', $ip),
        hash('sha256', $date . "\0" . $session),
    ];
}

function assert_checkin_rate_limit(PDO $pdo, string $date, string $session): void
{
    [$ipHash, $sessionHash] = checkin_rate_limit_keys($date, $session);
    $stmt = $pdo->prepare(
        'SELECT GREATEST(1, TIMESTAMPDIFF(SECOND, NOW(), `blocked_until`))
         FROM `checkin_attempt_limits`
         WHERE `ip_hash` = ? AND `session_hash` = ? AND `blocked_until` > NOW()'
    );
    $stmt->execute([$ipHash, $sessionHash]);
    $retryAfter = $stmt->fetchColumn();
    if ($retryAfter !== false) {
        header('Retry-After: ' . (int) $retryAfter);
        fail('Terlalu banyak percobaan NIM gagal. Silakan coba lagi setelah beberapa menit.', 429);
    }
}

function record_checkin_failure(PDO $pdo, string $date, string $session): int
{
    [$ipHash, $sessionHash] = checkin_rate_limit_keys($date, $session);
    $pdo->exec(
        'DELETE FROM `checkin_attempt_limits`
         WHERE `window_started_at` < DATE_SUB(NOW(), INTERVAL 1 DAY)'
    );
    $stmt = $pdo->prepare(
        'INSERT INTO `checkin_attempt_limits`
            (`ip_hash`, `session_hash`, `window_started_at`, `failed_attempts`, `blocked_until`)
         VALUES (?, ?, NOW(), 1, NULL)
         ON DUPLICATE KEY UPDATE
            `blocked_until` = IF(
                `window_started_at` < DATE_SUB(NOW(), INTERVAL 15 MINUTE),
                NULL,
                IF(`failed_attempts` >= ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE), `blocked_until`)
            ),
            `failed_attempts` = IF(
                `window_started_at` < DATE_SUB(NOW(), INTERVAL 15 MINUTE),
                1,
                `failed_attempts` + 1
            ),
            `window_started_at` = IF(
                `window_started_at` < DATE_SUB(NOW(), INTERVAL 15 MINUTE),
                NOW(),
                `window_started_at`
            )'
    );
    $stmt->execute([$ipHash, $sessionHash, CHECKIN_FAILURE_LIMIT - 1]);

    $stmt = $pdo->prepare(
        'SELECT `failed_attempts` FROM `checkin_attempt_limits`
         WHERE `ip_hash` = ? AND `session_hash` = ?'
    );
    $stmt->execute([$ipHash, $sessionHash]);
    return (int) $stmt->fetchColumn();
}

function member_out(array $row): array
{
    return ['nim' => $row['nim'], 'name' => $row['name'], 'role' => $row['role']];
}

function find_active_qr_session(PDO $pdo, string $date, string $session): ?array
{
    $stmt = $pdo->prepare('SELECT `token`, `expires_at` FROM `qr_sessions` WHERE `date` = ? AND `session` = ?');
    $stmt->execute([$date, $session]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    $expiresAt = strtotime((string) $row['expires_at']);
    if ($expiresAt === false || $expiresAt <= time()) {
        return null;
    }
    return $row;
}

function find_entry(PDO $pdo, int $id): array
{
    $stmt = $pdo->prepare('SELECT * FROM `borrow_entries` WHERE `id` = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        fail('Catatan peminjaman tidak ditemukan.', 404);
    }
    return $row;
}

function find_attendance(PDO $pdo, int $id): array
{
    $stmt = $pdo->prepare('SELECT * FROM `attendance` WHERE `id` = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        fail('Catatan absensi tidak ditemukan.', 404);
    }
    return $row;
}

$action = (string) ($_GET['action'] ?? '');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $pdo = db();

    if ($method === 'GET') {
        switch ($action) {
            case 'entries':
                out(array_map('entry_out', $pdo->query('SELECT * FROM `borrow_entries` ORDER BY `id`')->fetchAll()) ?: []);
            case 'attendance':
                out(array_map('att_out', $pdo->query('SELECT * FROM `attendance` ORDER BY `id`')->fetchAll()) ?: []);
            case 'members':
                out($pdo->query('SELECT * FROM `members` ORDER BY `nim`')->fetchAll() ?: []);
            case 'qr_sessions':
                $sessions = [];
                $stmt = $pdo->prepare('SELECT `date`, `session`, `token` FROM `qr_sessions` WHERE `expires_at` > ?');
                $stmt->execute([date('Y-m-d H:i:s')]);
                foreach ($stmt->fetchAll() as $row) {
                    $sessions[$row['date'] . '::' . $row['session']] = $row['token'];
                }
                out($sessions);
            case 'counts':
                $row = $pdo->query(
                    'SELECT
                        COALESCE(SUM(`returned_date` IS NULL), 0) AS `active`,
                        COALESCE(SUM(`returned_date` IS NULL AND `return_date` <= CURDATE()), 0) AS `dashboard`,
                        COALESCE(SUM(`borrow_date` = CURDATE()), 0) AS `today`,
                        COALESCE(SUM(`returned_date` IS NOT NULL), 0) AS `history`
                     FROM `borrow_entries`'
                )->fetch();
                $attendance = (int) $pdo->query(
                    "SELECT COUNT(*) FROM `attendance` WHERE `date` = CURDATE() AND `status` = 'Hadir'"
                )->fetchColumn();
                out([
                    'dashboard' => (int) $row['dashboard'],
                    'active' => (int) $row['active'],
                    'today' => (int) $row['today'],
                    'history' => (int) $row['history'],
                    'attendance' => $attendance,
                ]);
            case 'checkin_session':
                $date = (string) ($_GET['date'] ?? '');
                $session = (string) ($_GET['session'] ?? '');
                $token = (string) ($_GET['token'] ?? '');
                $qrRow = ($date !== '' && $session !== '' && $token !== '')
                    ? find_active_qr_session($pdo, $date, $session)
                    : null;
                $valid = $qrRow !== null && hash_equals((string) $qrRow['token'], $token);
                out(['valid' => $valid, 'date' => $date, 'session' => $session]);
            case 'validate_nim':
                $date = (string) ($_GET['date'] ?? '');
                $session = (string) ($_GET['session'] ?? '');
                $token = (string) ($_GET['token'] ?? '');
                $nim = trim((string) ($_GET['nim'] ?? ''));
                $qrRow = ($date !== '' && $session !== '' && $token !== '')
                    ? find_active_qr_session($pdo, $date, $session)
                    : null;
                if ($qrRow === null || !hash_equals((string) $qrRow['token'], $token)) {
                    fail('Sesi QR tidak valid atau sudah kedaluwarsa.', 403);
                }
                assert_checkin_rate_limit($pdo, $date, $session);

                $stmt = $pdo->prepare('SELECT `nim`, `name`, `role` FROM `members` WHERE `nim` = ? LIMIT 1');
                $stmt->execute([$nim]);
                $member = $stmt->fetch();
                if (!$member) {
                    if (record_checkin_failure($pdo, $date, $session) >= CHECKIN_FAILURE_LIMIT) {
                        fail('Terlalu banyak percobaan NIM gagal. Silakan coba lagi setelah beberapa menit.', 429);
                    }
                    fail('NIM tidak terdaftar.', 404);
                }
                out(member_out($member));
        }
        fail('Aksi tidak dikenal.', 404);
    }

    if ($method === 'POST') {
        $in = input();

        switch ($action) {
            case 'entry.create':
                $image = str_opt($in, 'imageUrl', 2000000);
                $stmt = $pdo->prepare(
                    'INSERT INTO `borrow_entries`
                        (`name`, `quantity`, `borrow_date`, `return_date`, `owner`, `phone`, `purpose`, `item_condition`, `image_url`)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    str_req($in, 'name', 100),
                    int_req($in, 'quantity'),
                    date_req($in, 'borrowDate'),
                    date_req($in, 'returnDate'),
                    str_req($in, 'owner', 100),
                    str_req($in, 'phone', 20),
                    str_opt($in, 'purpose', 500),
                    str_opt($in, 'condition', 500),
                    $image === '' ? null : $image,
                ]);
                out(entry_out(find_entry($pdo, (int) $pdo->lastInsertId())), 201);

            case 'entry.update':
                $entry = find_entry($pdo, id_req($in));
                $returnDate = date_req($in, 'returnDate');
                if ($returnDate < $entry['borrow_date']) {
                    fail('Rencana pengembalian tidak boleh sebelum tanggal dipinjam.');
                }
                $stmt = $pdo->prepare(
                    'UPDATE `borrow_entries`
                     SET `name` = ?, `quantity` = ?, `owner` = ?, `phone` = ?, `return_date` = ?, `purpose` = ?, `item_condition` = ?
                     WHERE `id` = ?'
                );
                $stmt->execute([
                    str_req($in, 'name', 100),
                    int_req($in, 'quantity'),
                    str_req($in, 'owner', 100),
                    str_req($in, 'phone', 20),
                    $returnDate,
                    str_opt($in, 'purpose', 500),
                    str_opt($in, 'condition', 500),
                    $entry['id'],
                ]);
                out(entry_out(find_entry($pdo, (int) $entry['id'])));

            case 'entry.return':
                $entry = find_entry($pdo, id_req($in));
                $stmt = $pdo->prepare('UPDATE `borrow_entries` SET `returned_date` = CURDATE() WHERE `id` = ? AND `returned_date` IS NULL');
                $stmt->execute([$entry['id']]);
                out(entry_out(find_entry($pdo, (int) $entry['id'])));

            case 'entry.restore':
                $entry = find_entry($pdo, id_req($in));
                $stmt = $pdo->prepare('UPDATE `borrow_entries` SET `returned_date` = NULL WHERE `id` = ?');
                $stmt->execute([$entry['id']]);
                out(entry_out(find_entry($pdo, (int) $entry['id'])));

            case 'entry.delete':
                $entry = find_entry($pdo, id_req($in));
                $stmt = $pdo->prepare('DELETE FROM `borrow_entries` WHERE `id` = ?');
                $stmt->execute([$entry['id']]);
                out(['deleted' => true]);

            case 'entry.clear_history':
                $count = $pdo->exec('DELETE FROM `borrow_entries` WHERE `returned_date` IS NOT NULL');
                out(['deleted' => (int) $count]);

            case 'entry.remind':
                $entry = find_entry($pdo, id_req($in));
                $res = fonnte_remind_entry($pdo, $entry);
                if (!$res['ok']) {
                    fail((string) $res['error'], 400);
                }
                out([
                    'ok' => true,
                    'entry' => entry_out($res['entry']),
                    'fonnte' => $res['response'],
                ]);

            case 'entry.remind_due':
                $force = !empty($in['force']);
                $res = fonnte_remind_due_entries($pdo, $force);
                if (!$res['ok'] && $res['sent'] === 0 && $res['skipped'] === 0) {
                    fail((string) $res['error'], 400);
                }
                out($res);

            case 'attendance.create':
                $checkIn = time_value($in, 'checkIn');
                $checkOut = time_value($in, 'checkOut');
                validate_time_range($checkIn, $checkOut);
                $stmt = $pdo->prepare(
                    'INSERT INTO `attendance` (`date`, `session`, `nim`, `name`, `role`, `status`, `check_in`, `check_out`, `note`)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    date_req($in, 'date'),
                    str_req($in, 'session', 50),
                    str_opt($in, 'nim', 30),
                    str_req($in, 'name', 100),
                    str_opt($in, 'role', 100),
                    status_req($in),
                    $checkIn,
                    $checkOut,
                    str_opt($in, 'note', 300),
                ]);
                out(att_out(find_attendance($pdo, (int) $pdo->lastInsertId())), 201);

            case 'attendance.update':
                $existing = find_attendance($pdo, id_req($in));
                $sets = [];
                $params = [];
                $nextCheckIn = (string) $existing['check_in'];
                $nextCheckOut = (string) $existing['check_out'];
                if (array_key_exists('status', $in)) {
                    $sets[] = '`status` = ?';
                    $params[] = status_req($in);
                }
                if (array_key_exists('checkIn', $in)) {
                    $nextCheckIn = time_value($in, 'checkIn');
                    $sets[] = '`check_in` = ?';
                    $params[] = $nextCheckIn;
                }
                if (array_key_exists('checkOut', $in)) {
                    $nextCheckOut = time_value($in, 'checkOut');
                    $sets[] = '`check_out` = ?';
                    $params[] = $nextCheckOut;
                }
                if (array_key_exists('note', $in)) {
                    $sets[] = '`note` = ?';
                    $params[] = str_opt($in, 'note', 300);
                }
                if (!$sets) {
                    fail('Tidak ada perubahan yang dikirim.');
                }
                validate_time_range($nextCheckIn, $nextCheckOut);
                $params[] = $in['id'];
                $pdo->prepare('UPDATE `attendance` SET ' . implode(', ', $sets) . ' WHERE `id` = ?')->execute($params);
                out(att_out(find_attendance($pdo, id_req($in))));

            case 'attendance.delete':
                $row = find_attendance($pdo, id_req($in));
                $stmt = $pdo->prepare('DELETE FROM `attendance` WHERE `id` = ?');
                $stmt->execute([$row['id']]);
                out(['deleted' => true]);

            case 'attendance.clear_session':
                $stmt = $pdo->prepare('DELETE FROM `attendance` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([date_req($in, 'date'), str_req($in, 'session', 50)]);
                out(['deleted' => $stmt->rowCount()]);

            case 'attendance.copy_roster':
                $date = date_req($in, 'date');
                $session = str_req($in, 'session', 50);
                $sourceDate = date_req($in, 'sourceDate');
                $sourceSession = str_req($in, 'sourceSession', 50);
                $stmt = $pdo->prepare('SELECT `nim`, `name`, `role` FROM `attendance` WHERE `date` = ? AND `session` = ? ORDER BY `id`');
                $stmt->execute([$sourceDate, $sourceSession]);
                $source = $stmt->fetchAll();
                if (!$source) {
                    fail('Sesi sumber tidak memiliki catatan anggota.', 404);
                }
                $stmt = $pdo->prepare('SELECT LOWER(`name`) FROM `attendance` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([$date, $session]);
                $existing = array_map('strval', $stmt->fetchAll(PDO::FETCH_COLUMN));
                $insert = $pdo->prepare(
                    'INSERT INTO `attendance` (`date`, `session`, `nim`, `name`, `role`, `status`) VALUES (?, ?, ?, ?, ?, \'Belum dicek\')'
                );
                $added = 0;
                foreach ($source as $member) {
                    if (in_array(strtolower($member['name']), $existing, true)) {
                        continue;
                    }
                    $insert->execute([$date, $session, $member['nim'], $member['name'], $member['role']]);
                    $existing[] = strtolower($member['name']);
                    $added++;
                }
                out(['added' => $added]);

            case 'attendance.checkin':
                $date = date_req($in, 'date');
                $session = str_req($in, 'session', 50);
                $token = str_req($in, 'token', 16);
                $nim = str_req($in, 'nim', 30);
                $selfie = str_req($in, 'selfie', 7000000);
                $environment = str_req($in, 'environment', 7000000);

                $qrRow = find_active_qr_session($pdo, $date, $session);
                if ($qrRow === null || !hash_equals((string) $qrRow['token'], $token)) {
                    fail('Sesi QR tidak valid atau sudah kedaluwarsa. Silakan scan ulang QR Code absensi.', 403);
                }
                assert_checkin_rate_limit($pdo, $date, $session);

                $stmt = $pdo->prepare('SELECT * FROM `members` WHERE `nim` = ? LIMIT 1');
                $stmt->execute([$nim]);
                $member = $stmt->fetch();
                if (!$member) {
                    if (record_checkin_failure($pdo, $date, $session) >= CHECKIN_FAILURE_LIMIT) {
                        fail('Terlalu banyak percobaan NIM gagal. Silakan coba lagi setelah beberapa menit.', 429);
                    }
                    fail('NIM "' . $nim . '" tidak terdaftar di database sie perlengkapan. Silakan periksa kembali dan ulangi input.', 404);
                }

                $pdo->beginTransaction();
                try {
                    $stmt = $pdo->prepare(
                        'SELECT `id`, `nim`, `role`, `check_in`, `note` FROM `attendance`
                         WHERE `date` = ? AND `session` = ? AND (`nim` = ? OR LOWER(`name`) = LOWER(?))
                         LIMIT 1 FOR UPDATE'
                    );
                    $stmt->execute([$date, $session, $member['nim'], $member['name']]);
                    $existingRow = $stmt->fetch();
                    if ($existingRow && trim((string) $existingRow['check_in']) !== '') {
                        $pdo->commit();
                        out([
                            'already' => true,
                            'checkIn' => (string) $existingRow['check_in'],
                            'member' => member_out($member),
                            'date' => $date,
                            'session' => $session,
                        ]);
                    }

                    $now = date('H:i');
                    $qrNote = 'Check-in QR (NIM: ' . $member['nim'] . ')';
                    if ($existingRow) {
                        $selfiePath = save_capture($selfie, 'wajah', $member['nim']);
                        $environmentPath = save_capture($environment, 'lokasi', $member['nim']);
                        $stmt = $pdo->prepare(
                            'UPDATE `attendance`
                             SET `nim` = ?, `role` = ?, `status` = \'Hadir\', `check_in` = ?, `note` = ?,
                                 `selfie_path` = ?, `environment_path` = ?
                             WHERE `id` = ?'
                        );
                        $stmt->execute([
                            $member['nim'],
                            trim((string) $existingRow['role']) !== '' ? $existingRow['role'] : $member['role'],
                            $now,
                            trim((string) $existingRow['note']) !== '' ? $existingRow['note'] : $qrNote,
                            $selfiePath,
                            $environmentPath,
                            $existingRow['id'],
                        ]);
                        $pdo->commit();
                        out([
                            'already' => false,
                            'checkIn' => $now,
                            'member' => member_out($member),
                            'date' => $date,
                            'session' => $session,
                        ]);
                    }

                    $selfiePath = save_capture($selfie, 'wajah', $member['nim']);
                    $environmentPath = save_capture($environment, 'lokasi', $member['nim']);
                    $stmt = $pdo->prepare(
                        'INSERT INTO `attendance`
                         (`date`, `session`, `nim`, `name`, `role`, `status`, `check_in`, `note`, `selfie_path`, `environment_path`)
                         VALUES (?, ?, ?, ?, ?, \'Hadir\', ?, ?, ?, ?)'
                    );
                    $stmt->execute([
                        $date,
                        $session,
                        $member['nim'],
                        $member['name'],
                        $member['role'],
                        $now,
                        $qrNote,
                        $selfiePath,
                        $environmentPath,
                    ]);
                    $pdo->commit();
                    out([
                        'already' => false,
                        'checkIn' => $now,
                        'member' => member_out($member),
                        'date' => $date,
                        'session' => $session,
                    ], 201);
                } catch (PDOException $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                        $stmt = $pdo->prepare(
                            'SELECT `check_in` FROM `attendance`
                             WHERE `date` = ? AND `session` = ? AND (`nim` = ? OR LOWER(`name`) = LOWER(?))
                             LIMIT 1'
                        );
                        $stmt->execute([$date, $session, $member['nim'], $member['name']]);
                        $existingCheckIn = $stmt->fetchColumn();
                        out([
                            'already' => true,
                            'checkIn' => $existingCheckIn !== false ? (string) $existingCheckIn : '',
                            'member' => member_out($member),
                            'date' => $date,
                            'session' => $session,
                        ]);
                    }
                    throw $e;
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    throw $e;
                }

            case 'member.create':
                $nim = str_req($in, 'nim', 30);
                $stmt = $pdo->prepare('SELECT `nim` FROM `members` WHERE `nim` = ? LIMIT 1');
                $stmt->execute([$nim]);
                if ($stmt->fetchColumn() !== false) {
                    fail('NIM "' . $nim . '" sudah terdaftar.', 409);
                }
                $stmt = $pdo->prepare('INSERT INTO `members` (`nim`, `name`, `role`) VALUES (?, ?, ?)');
                $stmt->execute([$nim, str_req($in, 'name', 100), str_opt($in, 'role', 100)]);
                out(['nim' => $nim], 201);

            case 'member.delete':
                $nim = str_req($in, 'nim', 30);
                $stmt = $pdo->prepare('DELETE FROM `members` WHERE `nim` = ?');
                $stmt->execute([$nim]);
                out(['deleted' => $stmt->rowCount()]);

            case 'qr_session.create':
                $date = date_req($in, 'date');
                $session = str_req($in, 'session', 50);
                $qrRow = find_active_qr_session($pdo, $date, $session);
                if ($qrRow !== null) {
                    out([
                        'token' => (string) $qrRow['token'],
                        'expiresAt' => (string) $qrRow['expires_at'],
                    ]);
                }
                $token = bin2hex(random_bytes(4));
                $expiresAt = date('Y-m-d H:i:s', time() + QR_TOKEN_TTL_SECONDS);
                $stmt = $pdo->prepare(
                    'INSERT INTO `qr_sessions` (`date`, `session`, `token`, `expires_at`)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE `token` = VALUES(`token`), `expires_at` = VALUES(`expires_at`)'
                );
                $stmt->execute([$date, $session, $token, $expiresAt]);
                out(['token' => $token, 'expiresAt' => $expiresAt]);
        }
        fail('Aksi tidak dikenal.', 404);
    }

    fail('Metode request tidak diizinkan.', 405);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $driverCode = (int) ($e->errorInfo[1] ?? 0);
    if ($driverCode === 1049) {
        fail('Database "makasi" belum ada. Impor makasi.sql lewat phpMyAdmin terlebih dahulu.', 500);
    }
    if ($driverCode === 1146) {
        fail('Tabel database belum ada. Impor makasi.sql lewat phpMyAdmin terlebih dahulu.', 500);
    }
    if ($driverCode === 1062) {
        fail('Data absensi dengan kombinasi tanggal, sesi, dan NIM tersebut sudah ada.', 409);
    }
    if (in_array($driverCode, [1045, 2002, 2006], true)) {
        fail('MySQL tidak dapat dihubungi. Pastikan modul Apache dan MySQL XAMPP sudah berjalan.', 500);
    }
    fail('Terjadi kesalahan pada server database.', 500);
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail('Terjadi kesalahan pada server.', 500);
}
