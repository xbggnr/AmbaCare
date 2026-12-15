<?php

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        $msg = $e->getMessage();
        if (strpos($msg, '1049') !== false) {
            die('Koneksi database gagal: database "' . e(DB_NAME) . '" tidak ditemukan.');
        }
        if (strpos($msg, '1045') !== false) {
            die('Koneksi database gagal: username atau password MySQL ditolak.');
        }
        if (strpos($msg, '2002') !== false || strpos($msg, 'No such file or directory') !== false) {
            die('Koneksi database gagal: server "' . e(DB_HOST) . '" tidak terhubung. Pastikan file config.hosting.php ada di folder app/ (atau htdocs/).');
        }
        die('Koneksi database gagal: ' . e($msg));
    }

    return $pdo;
}

function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $_GET[$key] ?? $default));
}

function post_str(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function get_str(string $key, string $default = ''): string
{
    return trim((string) ($_GET[$key] ?? $default));
}

function get_int(string $key, int $default = 0): int
{
    return (int) ($_GET[$key] ?? $default);
}

function post_int(string $key, int $default = 0): int
{
    return (int) ($_POST[$key] ?? $default);
}

function url(string $path = ''): string
{
    $prefix = BASE_URL === '' ? '' : BASE_URL;
    $clean = ltrim($path, '/');
    return $clean === '' ? ($prefix === '' ? '/' : $prefix . '/') : $prefix . '/' . $clean;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pull_flash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $item = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $item;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if ($token === '' || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        render_error_page(419, 'Sesi formulir kedaluwarsa', 'Permintaan tidak valid atau token keamanan tidak cocok. Muat ulang halaman lalu coba lagi.');
        exit;
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login_any(): array
{
    $sessionUser = current_user();
    if (!$sessionUser || empty($sessionUser['id'])) {
        flash('warning', 'Silakan masuk terlebih dahulu.');
        redirect('login.php');
    }

    $stmt = query('SELECT id, username, nama, role, aktif FROM users WHERE id = ?', [(int) $sessionUser['id']]);
    $user = $stmt->fetch();
    if (!$user || (int) $user['aktif'] !== 1) {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('danger', 'Akun tidak aktif atau tidak ditemukan.');
        redirect('login.php');
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'nama' => $user['nama'],
        'role' => $user['role'],
    ];

    return $_SESSION['user'];
}

function require_login(): array
{
    $user = require_login_any();
    if (($user['role'] ?? '') === 'pasien') {
        redirect('portal/dashboard.php');
    }
    return $user;
}

function current_pasien(): ?array
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'pasien') {
        return null;
    }
    $row = query('SELECT * FROM pasien WHERE user_id = ?', [(int) $user['id']])->fetch();
    return $row ?: null;
}

function require_pasien(bool $allowIncomplete = false): array
{
    $user = require_login_any();
    if (($user['role'] ?? '') !== 'pasien') {
        redirect('dashboard.php');
    }
    if (!$allowIncomplete && current_pasien() === null) {
        flash('warning', 'Silakan lengkapi data diri Anda terlebih dahulu.');
        redirect('portal/profil.php');
    }
    return $user;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function require_role(string $role): array
{
    $user = require_login();
    if ($user['role'] !== $role) {
        http_response_code(403);
        render_error_page(403, 'Akses ditolak', 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.');
        exit;
    }
    return $user;
}

function like(string $term): string
{
    return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
}

function delete_row(string $table, int $id, string $inUseMessage): array
{
    $allowed = ['pasien', 'dokter', 'jadwal_praktik', 'kunjungan'];
    if (!in_array($table, $allowed, true)) {
        return ['ok' => false, 'error' => 'Tabel tidak dikenal.'];
    }

    $exists = query("SELECT id FROM {$table} WHERE id = ?", [$id])->fetch();
    if (!$exists) {
        return ['ok' => false, 'error' => 'Data tidak ditemukan.'];
    }

    try {
        query("DELETE FROM {$table} WHERE id = ?", [$id]);
        return ['ok' => true, 'error' => ''];
    } catch (PDOException $ex) {
        if ((string) $ex->getCode() === '23000') {
            return ['ok' => false, 'error' => $inUseMessage];
        }
        throw $ex;
    }
}

function not_found(string $backPath = 'dashboard.php', string $backLabel = 'Kembali'): never
{
    http_response_code(404);
    render_error_page(404, 'Data tidak ditemukan', 'Data yang Anda cari tidak tersedia atau telah dihapus.', $backPath, $backLabel);
    exit;
}

function render_error_page(int $code, string $title, string $message, string $backPath = 'dashboard.php', string $backLabel = 'Kembali ke dashboard'): void
{
    $user = current_user();
    $layoutMode = $user ? 'app' : 'auth';
    $pageTitle = $title . ' - ' . APP_NAME;
    $breadcrumbs = [['label' => 'Ruang kerja', 'url' => 'dashboard.php'], ['label' => (string) $code]];
    $activeNav = '';
    require __DIR__ . '/layout/header.php';
    echo '<div class="card border-0 shadow-sm ambacare-card"><div class="card-body p-4">';
    echo '<span class="badge bg-danger-subtle text-danger mb-2">HTTP ' . e($code) . '</span>';
    echo '<h1 class="h4 mb-2">' . e($title) . '</h1>';
    echo '<p class="text-muted mb-4">' . e($message) . '</p>';
    $target = $user ? url($backPath) : url('index.php');
    $label = $user ? $backLabel : 'Kembali ke beranda';
    echo '<a href="' . e($target) . '" class="btn btn-primary">' . e($label) . '</a>';
    echo '</div></div>';
    require __DIR__ . '/layout/footer.php';
}

function paginate(string $countSql, string $dataSql, array $params = [], int $page = 1, int $perPage = 10): array
{
    $perPage = max(1, min(100, $perPage));
    $total = (int) query($countSql, $params)->fetchColumn();
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($pages, $page));
    $offset = ($page - 1) * $perPage;
    $rows = query($dataSql . ' LIMIT ' . $perPage . ' OFFSET ' . $offset, $params)->fetchAll();
    $from = $total === 0 ? 0 : $offset + 1;
    $to = $total === 0 ? 0 : min($total, $offset + count($rows));

    return [
        'rows' => $rows,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'per_page' => $perPage,
        'from' => $from,
        'to' => $to,
    ];
}

function no_rm(int $id): string
{
    return 'RM-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
}

function parse_rm_id(string $term): ?int
{
    if (preg_match('/^RM-0*(\d+)$/i', trim($term), $matches)) {
        return (int) $matches[1];
    }
    return null;
}

function no_antrian_fmt(int $no): string
{
    return str_pad((string) $no, 2, '0', STR_PAD_LEFT);
}

function hari_list(): array
{
    return [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];
}

function hari_nama(int $hari): string
{
    $list = hari_list();
    return $list[$hari] ?? '-';
}

function format_tanggal(string $ymd, bool $withDay = false): string
{
    if ($ymd === '') {
        return '-';
    }
    $ts = strtotime($ymd);
    if ($ts === false) {
        return $ymd;
    }
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $dayNum = (int) date('j', $ts);
    $monthNum = (int) date('n', $ts);
    $year = date('Y', $ts);
    $text = $dayNum . ' ' . ($months[$monthNum] ?? '') . ' ' . $year;
    if ($withDay) {
        $text = hari_nama((int) date('N', $ts)) . ', ' . $text;
    }
    return $text;
}

function format_jam(string $mulai, string $selesai = ''): string
{
    $m = str_replace(':', '.', substr($mulai, 0, 5));
    if ($selesai === '') {
        return $m;
    }
    $s = str_replace(':', '.', substr($selesai, 0, 5));
    return $m . '–' . $s;
}

function hitung_umur(string $tglLahir): int
{
    $dob = DateTimeImmutable::createFromFormat('Y-m-d', $tglLahir);
    if (!$dob) {
        return 0;
    }
    $now = new DateTimeImmutable('today');
    return max(0, $dob->diff($now)->y);
}

function status_label(string $status): string
{
    return [
        'menunggu' => 'Menunggu',
        'diperiksa' => 'Diperiksa',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ][$status] ?? $status;
}

function status_badge(string $status): string
{
    $map = [
        'menunggu' => 'status-pill status-menunggu',
        'diperiksa' => 'status-pill status-diperiksa',
        'selesai' => 'status-pill status-selesai',
        'batal' => 'status-pill status-batal',
    ];
    $cls = $map[$status] ?? 'status-pill status-batal';
    return '<span class="' . $cls . '">' . e(status_label($status)) . '</span>';
}

function valid_date(string $ymd): bool
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $ymd);
    return $dt !== false && $dt->format('Y-m-d') === $ymd;
}

function valid_time_hm(string $hm): bool
{
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $hm) === 1;
}

function render_errors(array $errors): string
{
    if (empty($errors)) {
        return '';
    }
    $html = '<div class="alert ambacare-alert-danger py-2 px-3 small mb-3"><ul class="mb-0 ps-3">';
    foreach ($errors as $err) {
        $html .= '<li>' . e($err) . '</li>';
    }
    $html .= '</ul></div>';
    return $html;
}

function render_pagination(array $pager, string $path, array $queryParams, string $unitLabel): string
{
    $filtered = array_filter($queryParams, static fn ($v) => $v !== '' && $v !== 0 && $v !== '0');
    $buildUrl = static function (int $targetPage) use ($path, $filtered): string {
        $params = array_merge($filtered, ['page' => $targetPage]);
        return url($path . '?' . http_build_query($params));
    };

    $html = '<div class="card-footer bg-white border-top ambacare-border-light py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">';
    $html .= '<div class="small text-muted">Menampilkan ' . e($pager['from']) . '–' . e($pager['to']) . ' dari ' . e($pager['total']) . ' ' . e($unitLabel) . '</div>';
    $html .= '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';
    $prevDisabled = $pager['page'] <= 1 ? ' disabled' : '';
    $html .= '<li class="page-item' . $prevDisabled . '"><a class="page-link" href="' . e($buildUrl($pager['page'] - 1)) . '">‹</a></li>';
    for ($i = 1; $i <= $pager['pages']; $i++) {
        $active = $i === $pager['page'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e($buildUrl($i)) . '">' . e($i) . '</a></li>';
    }
    $nextDisabled = $pager['page'] >= $pager['pages'] ? ' disabled' : '';
    $html .= '<li class="page-item' . $nextDisabled . '"><a class="page-link" href="' . e($buildUrl($pager['page'] + 1)) . '">›</a></li>';
    $html .= '</ul></nav></div>';
    return $html;
}

