<?php

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    static $prefix = null;
    if ($prefix === null) {
        $root = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
        $script = $_SERVER['SCRIPT_FILENAME'] ?? '';
        $scriptDir = $script !== '' ? str_replace('\\', '/', (string) realpath(dirname($script))) : $root;

        if (
            $root !== ''
            && $scriptDir !== ''
            && strcasecmp($scriptDir, $root) !== 0
            && stripos($scriptDir, $root . '/') === 0
        ) {
            $rel = trim(substr($scriptDir, strlen($root) + 1), '/');
            $depth = $rel === '' ? 0 : (substr_count($rel, '/') + 1);
            $prefix = str_repeat('../', $depth);
        } else {
            $prefix = '';
        }
    }

    $clean = ltrim($path, '/');
    if ($clean === '') {
        return $prefix !== '' ? $prefix : './';
    }
    return $prefix . $clean;
}

function current_rel_script(): string
{
    $root = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $script = $_SERVER['SCRIPT_FILENAME'] ?? '';
    $realScript = $script !== '' ? str_replace('\\', '/', (string) realpath($script)) : '';

    if ($root !== '' && $realScript !== '' && stripos($realScript, $root . '/') === 0) {
        return strtolower(substr($realScript, strlen($root) + 1));
    }
    return strtolower(basename($script));
}

function require_login(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

function is_admin(): bool
{
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function is_student(): bool
{
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'mahasiswa';
}

function is_lecturer(): bool
{
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'dosen';
}

function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        $type = ($f['type'] ?? 'success') === 'error' ? 'error' : 'success';
        $icon = $type === 'error'
            ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
            : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
        echo '<div class="alert ' . e($type) . '" role="status">' . $icon . '<span>' . e($f['msg']) . '</span></div>';
        unset($_SESSION['flash']);
    }
}

function format_rupiah($nominal): string
{
    $val = (float) ($nominal ?? 0);
    if ($val <= 0) {
        return 'Gratis';
    }
    return 'Rp ' . number_format($val, 0, ',', '.');
}

function format_tanggal(?string $date, bool $withTime = false): string
{
    if ($date === null || trim($date) === '' || strpos($date, '0000-00-00') === 0) {
        return '-';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return $date;
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $d = (int) date('j', $ts);
    $m = $bulan[(int) date('n', $ts)] ?? date('M', $ts);
    $y = date('Y', $ts);
    $formatted = "$d $m $y";
    if ($withTime) {
        $formatted .= ', ' . date('H:i', $ts);
    }
    return $formatted;
}

function truncate_text(?string $text, int $limit = 140): string
{
    $str = trim((string) $text);
    if ($str === '') {
        return '';
    }
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($str, 0, $limit, '…', 'UTF-8');
    }
    return strlen($str) > $limit ? substr($str, 0, $limit - 1) . '…' : $str;
}

function status_badge_class(?string $status): string
{
    $s = strtolower(trim((string) $status));
    switch ($s) {
        case 'dibuka':
        case 'disetujui':
        case 'diterima':
            return 'green';
        case 'menunggu':
        case 'menunggu verifikasi':
        case 'draft':
            return 'orange';
        case 'ditutup':
        case 'ditolak':
            return 'red';
        case 'selesai':
            return 'blue';
        default:
            return '';
    }
}

function render_error_page(
    string $title,
    string $message,
    int $code = 404,
    string $backPath = 'index.php',
    string $backLabel = 'Kembali ke Beranda'
): void {
    http_response_code($code);
    $page_title = $title;
    require __DIR__ . '/header.php';
    echo '<div class="state-card">';
    echo '<div class="state-icon error"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>';
    echo '<h1>' . e($title) . '</h1>';
    echo '<p class="muted">' . e($message) . '</p>';
    echo '<div class="state-actions"><a class="btn" href="' . e(base_url($backPath)) . '">' . e($backLabel) . '</a></div>';
    echo '</div>';
    require __DIR__ . '/footer.php';
    exit;
}
