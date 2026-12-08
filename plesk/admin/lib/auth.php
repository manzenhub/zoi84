<?php
// Prijava, sesija, CSRF zaštita i ograničenje pokušaja prijave.
declare(strict_types=1);

function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function start_session(): void {
    session_name('zoiadmin');
    if (PHP_VERSION_ID >= 70300) session_set_cookie_params(['lifetime' => 0, 'path' => '/admin/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Strict']);
    else session_set_cookie_params(0, '/admin/; samesite=Strict', '', is_https(), true);   // PHP 7.2
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
    // automatska odjava nakon 2 sata neaktivnosti
    if (!empty($_SESSION['u']) && time() - ($_SESSION['t'] ?? 0) > 7200) { $_SESSION = []; session_regenerate_id(true); }
    $_SESSION['t'] = time();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function security_headers(): void {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; frame-ancestors 'none'; form-action 'self'");
}

function users(): array { return db_load('_users', []); }
function current_user(): ?array {
    if (empty($_SESSION['u'])) return null;
    foreach (users() as $u) if (hash_equals($u['u'], $_SESSION['u'])) return $u;
    return null;
}

function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function ini_bytes(string $v): int {
    $n = (int) $v; $u = strtolower(substr(trim($v), -1));
    return $u === 'g' ? $n << 30 : ($u === 'm' ? $n << 20 : ($u === 'k' ? $n << 10 : $n));
}
function check_csrf(): void {
    // prevelik zahtjev: PHP odbaci cijelu formu, pa javi jasnu poruku umjesto greške o sigurnosti
    $len = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0); $max = ini_bytes((string) ini_get('post_max_size'));
    if ($max > 0 && $len > $max) { http_response_code(413); exit('Fajlovi su preveliki za server (najviše ' . e(ini_get('post_max_size')) . ' po spremanju). Vratite se nazad i dodajte manje fajlova odjednom.'); }
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Sigurnosna provjera nije prošla. Osvježite stranicu i pokušajte ponovo.'); }
}

/* ograničenje: 5 neuspjelih pokušaja s iste IP adrese u 15 minuta */
function client_ip(): string { return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'); }
function login_blocked(): bool {
    $a = db_load('_login', []); $ip = hash('sha256', client_ip());
    $recent = array_filter($a[$ip] ?? [], function ($t) { return $t > time() - 900; });
    return count($recent) >= 5;
}
function login_failed(): void {
    $a = db_load('_login', []); $ip = hash('sha256', client_ip());
    foreach ($a as $k => $ts) { $a[$k] = array_values(array_filter($ts, function ($t) { return $t > time() - 900; })); if (!$a[$k]) unset($a[$k]); }
    $a[$ip][] = time();
    db_save('_login', $a, false);
}
function login_ok(): void {
    $a = db_load('_login', []); unset($a[hash('sha256', client_ip())]); db_save('_login', $a, false);
}

function try_login(string $user, string $pass): bool {
    $user = mb_strtolower(trim($user));
    foreach (users() as $u) {
        if (hash_equals($u['u'], $user) && password_verify($pass, $u['hash'])) {
            session_regenerate_id(true);
            $_SESSION['u'] = $u['u'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            if (password_needs_rehash($u['hash'], PASSWORD_DEFAULT)) set_password($u['u'], $pass);
            return true;
        }
    }
    password_verify($pass, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG'); // isto vrijeme odgovora
    return false;
}

function set_password(string $user, string $pass): void {
    $all = users();
    foreach ($all as &$u) if ($u['u'] === $user) $u['hash'] = password_hash($pass, PASSWORD_DEFAULT);
    db_save('_users', $all, false);
}

function password_problem(string $p): ?string {
    if (mb_strlen($p) < 10) return 'Lozinka mora imati najmanje 10 znakova.';
    if (!preg_match('/[a-zA-ZčćšžđČĆŠŽĐ]/u', $p) || !preg_match('/\d/', $p)) return 'Lozinka mora sadržavati i slova i brojeve.';
    return null;
}
