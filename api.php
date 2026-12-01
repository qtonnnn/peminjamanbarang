<?php
// Endpoint JSON untuk seluruh halaman. Aksi dikirim lewat ?action=...

declare(strict_types=1);

require __DIR__ . '/includes/db.php';

// php.ini XAMPP memakai Europe/Berlin; samakan dengan jam browser & MySQL (WIB).
date_default_timezone_set('Asia/Jakarta');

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
    ];
}

function member_out(array $row): array
{
    return ['nim' => $row['nim'], 'name' => $row['name'], 'role' => $row['role']];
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
                foreach ($pdo->query('SELECT * FROM `qr_sessions`') as $row) {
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
                $stmt = $pdo->prepare('SELECT `token` FROM `qr_sessions` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([$date, $session]);
                $stored = $stmt->fetchColumn();
                $valid = $date !== '' && $session !== '' && $token !== ''
                    && $stored !== false && hash_equals((string) $stored, $token);
                out(['valid' => $valid, 'date' => $date, 'session' => $session]);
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

            case 'attendance.create':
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
                    time_value($in, 'checkIn'),
                    time_value($in, 'checkOut'),
                    str_opt($in, 'note', 300),
                ]);
                out(att_out(find_attendance($pdo, (int) $pdo->lastInsertId())), 201);

            case 'attendance.update':
                find_attendance($pdo, id_req($in));
                $sets = [];
                $params = [];
                if (array_key_exists('status', $in)) {
                    $sets[] = '`status` = ?';
                    $params[] = status_req($in);
                }
                if (array_key_exists('checkIn', $in)) {
                    $sets[] = '`check_in` = ?';
                    $params[] = time_value($in, 'checkIn');
                }
                if (array_key_exists('checkOut', $in)) {
                    $sets[] = '`check_out` = ?';
                    $params[] = time_value($in, 'checkOut');
                }
                if (array_key_exists('note', $in)) {
                    $sets[] = '`note` = ?';
                    $params[] = str_opt($in, 'note', 300);
                }
                if (!$sets) {
                    fail('Tidak ada perubahan yang dikirim.');
                }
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
                $stmt = $pdo->prepare('SELECT `name`, `role` FROM `attendance` WHERE `date` = ? AND `session` = ? ORDER BY `id`');
                $stmt->execute([$sourceDate, $sourceSession]);
                $source = $stmt->fetchAll();
                if (!$source) {
                    fail('Sesi sumber tidak memiliki catatan anggota.', 404);
                }
                $stmt = $pdo->prepare('SELECT LOWER(`name`) FROM `attendance` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([$date, $session]);
                $existing = array_map('strval', $stmt->fetchAll(PDO::FETCH_COLUMN));
                $insert = $pdo->prepare(
                    'INSERT INTO `attendance` (`date`, `session`, `name`, `role`, `status`) VALUES (?, ?, ?, ?, \'Belum dicek\')'
                );
                $added = 0;
                foreach ($source as $member) {
                    if (in_array(strtolower($member['name']), $existing, true)) {
                        continue;
                    }
                    $insert->execute([$date, $session, $member['name'], $member['role']]);
                    $existing[] = strtolower($member['name']);
                    $added++;
                }
                out(['added' => $added]);

            case 'attendance.checkin':
                $date = date_req($in, 'date');
                $session = str_req($in, 'session', 50);
                $token = str_req($in, 'token', 16);
                $nim = str_req($in, 'nim', 30);

                $stmt = $pdo->prepare('SELECT `token` FROM `qr_sessions` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([$date, $session]);
                $stored = $stmt->fetchColumn();
                if ($stored === false || !hash_equals((string) $stored, $token)) {
                    fail('Sesi QR tidak valid atau sudah kedaluwarsa. Silakan scan ulang QR Code absensi.', 403);
                }

                $stmt = $pdo->prepare('SELECT * FROM `members` WHERE `nim` = ? LIMIT 1');
                $stmt->execute([$nim]);
                $member = $stmt->fetch();
                if (!$member) {
                    fail('NIM "' . $nim . '" tidak terdaftar di database sie perlengkapan. Silakan periksa kembali dan ulangi input.', 404);
                }

                $stmt = $pdo->prepare(
                    'SELECT `check_in` FROM `attendance`
                     WHERE `date` = ? AND `session` = ? AND (`nim` = ? OR LOWER(`name`) = LOWER(?))
                     LIMIT 1'
                );
                $stmt->execute([$date, $session, $member['nim'], $member['name']]);
                $existingCheckIn = $stmt->fetchColumn();
                if ($existingCheckIn !== false) {
                    out([
                        'already' => true,
                        'checkIn' => (string) $existingCheckIn,
                        'member' => member_out($member),
                        'date' => $date,
                        'session' => $session,
                    ]);
                }

                $now = date('H:i');
                $stmt = $pdo->prepare(
                    'INSERT INTO `attendance` (`date`, `session`, `nim`, `name`, `role`, `status`, `check_in`, `note`)
                     VALUES (?, ?, ?, ?, ?, \'Hadir\', ?, ?)'
                );
                $stmt->execute([$date, $session, $member['nim'], $member['name'], $member['role'], $now, 'Check-in QR (NIM: ' . $member['nim'] . ')']);
                out([
                    'already' => false,
                    'checkIn' => $now,
                    'member' => member_out($member),
                    'date' => $date,
                    'session' => $session,
                ], 201);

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
                $stmt = $pdo->prepare('SELECT `token` FROM `qr_sessions` WHERE `date` = ? AND `session` = ?');
                $stmt->execute([$date, $session]);
                $token = $stmt->fetchColumn();
                if ($token === false) {
                    $token = bin2hex(random_bytes(4));
                    $stmt = $pdo->prepare('INSERT INTO `qr_sessions` (`date`, `session`, `token`) VALUES (?, ?, ?)');
                    $stmt->execute([$date, $session, $token]);
                }
                out(['token' => (string) $token]);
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
    if (in_array($driverCode, [1045, 2002, 2006], true)) {
        fail('MySQL tidak dapat dihubungi. Pastikan modul Apache dan MySQL XAMPP sudah berjalan.', 500);
    }
    fail('Terjadi kesalahan pada server database.', 500);
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail('Terjadi kesalahan pada server.', 500);
}
