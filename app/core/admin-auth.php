<?php
declare(strict_types=1);

const ADMIN_DEFAULT_ROUTE = '/dashboard';
const ADMIN_HASH_PLACEHOLDER = '<REDACTED>';
const ADMIN_LOGIN_ATTEMPT_LIMIT = 6;
const ADMIN_LOGIN_LOCKOUT_SECONDS = 900;
const ADMIN_LOGIN_FAILURE_DELAY_MICROSECONDS = 600000;

function admin_is_local_request(): bool
{
    $remoteAddr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

    return $remoteAddr === '127.0.0.1' || $remoteAddr === '::1';
}

function admin_is_https_request(): bool
{
    $https = strtolower(trim((string) ($_SERVER['HTTPS'] ?? '')));
    if ($https !== '' && $https !== 'off') {
        return true;
    }

    if ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443') {
        return true;
    }

    $forwardedProto = strtolower(trim((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')));

    return $forwardedProto === 'https';
}

function admin_current_host(): string
{
    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = preg_replace('/[^a-zA-Z0-9\.\-:\[\]]/', '', $host) ?? '';

    return $host !== '' ? $host : 'localhost';
}

function admin_require_secure_transport(): void
{
    if (admin_is_local_request() || admin_is_https_request()) {
        return;
    }

    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? admin_dashboard_path());
    header('Location: https://' . admin_current_host() . $requestUri, true, 301);
    exit;
}

function admin_config(): array
{
    static $cached = null;
    if (is_array($cached)) {
        return $cached;
    }

    $config = [
        'route' => ADMIN_DEFAULT_ROUTE,
        'password_hash' => ADMIN_HASH_PLACEHOLDER,
    ];

    $configFile = __DIR__ . '/../data/admin-config.php';
    if (is_file($configFile)) {
        $loaded = require $configFile;
        if (is_array($loaded)) {
            $route = trim((string) ($loaded['route'] ?? ''));
            if ($route !== '') {
                $config['route'] = '/' . ltrim($route, '/');
            }

            $hash = trim((string) ($loaded['password_hash'] ?? ''));
            if ($hash !== '') {
                $config['password_hash'] = $hash;
            }
        }
    }

    $envRoute = trim((string) getenv('PORTFOLIO_ADMIN_ROUTE'));
    if ($envRoute !== '') {
        $config['route'] = '/' . ltrim($envRoute, '/');
    }

    $envHash = trim((string) getenv('PORTFOLIO_ADMIN_PASSWORD_HASH'));
    if ($envHash !== '') {
        $config['password_hash'] = $envHash;
    }

    $cached = $config;

    return $cached;
}

function admin_dashboard_path(): string
{
    return (string) admin_config()['route'];
}

function admin_password_hash(): string
{
    return (string) admin_config()['password_hash'];
}

function admin_password_hash_is_configured(): bool
{
    $hash = admin_password_hash();
    if ($hash === '' || $hash === ADMIN_HASH_PLACEHOLDER) {
        return false;
    }

    $info = password_get_info($hash);

    return isset($info['algo']) && (int) $info['algo'] !== 0;
}

function admin_using_default_password(): bool
{
    return !admin_password_hash_is_configured();
}

function admin_session_fingerprint(): string
{
    $userAgent = trim((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown-user-agent'));

    return hash('sha256', $userAgent);
}

function admin_session_fingerprint_is_valid(): bool
{
    if (empty($_SESSION['admin_session_fp']) || !is_string($_SESSION['admin_session_fp'])) {
        return false;
    }

    return hash_equals($_SESSION['admin_session_fp'], admin_session_fingerprint());
}

function admin_login_is_locked_out(): bool
{
    admin_start_session();

    $attempts = (int) ($_SESSION['admin_login_attempts'] ?? 0);
    $windowStart = (int) ($_SESSION['admin_login_window_start'] ?? 0);
    if ($attempts <= 0 || $windowStart <= 0) {
        return false;
    }

    if ((time() - $windowStart) > ADMIN_LOGIN_LOCKOUT_SECONDS) {
        unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_window_start']);

        return false;
    }

    return $attempts >= ADMIN_LOGIN_ATTEMPT_LIMIT;
}

function admin_login_retry_after_seconds(): int
{
    admin_start_session();

    if (!admin_login_is_locked_out()) {
        return 0;
    }

    $windowStart = (int) ($_SESSION['admin_login_window_start'] ?? 0);
    $elapsed = max(0, time() - $windowStart);

    return max(0, ADMIN_LOGIN_LOCKOUT_SECONDS - $elapsed);
}

function admin_register_failed_login(): void
{
    admin_start_session();

    $now = time();
    $attempts = (int) ($_SESSION['admin_login_attempts'] ?? 0);
    $windowStart = (int) ($_SESSION['admin_login_window_start'] ?? 0);

    if ($windowStart <= 0 || ($now - $windowStart) > ADMIN_LOGIN_LOCKOUT_SECONDS) {
        $attempts = 0;
        $windowStart = $now;
    }

    $_SESSION['admin_login_attempts'] = $attempts + 1;
    $_SESSION['admin_login_window_start'] = $windowStart;
}

function admin_clear_failed_login_state(): void
{
    unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_window_start']);
}

function admin_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $sessionDir = __DIR__ . '/../../tmp/sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0755, true);
    }
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        ini_set('session.save_path', $sessionDir);
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');

    $secureCookie = admin_is_https_request() && !admin_is_local_request();

    session_name('portfolio_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function admin_is_authenticated(): bool
{
    admin_start_session();

    if (empty($_SESSION['admin_authenticated'])) {
        return false;
    }

    if (!admin_session_fingerprint_is_valid()) {
        admin_logout();

        return false;
    }

    return true;
}

function admin_login(string $password): bool
{
    admin_start_session();

    if (admin_login_is_locked_out()) {
        usleep(ADMIN_LOGIN_FAILURE_DELAY_MICROSECONDS);
        return false;
    }

    if (!admin_password_hash_is_configured()) {
        usleep(ADMIN_LOGIN_FAILURE_DELAY_MICROSECONDS);
        return false;
    }

    if (!password_verify($password, admin_password_hash())) {
        admin_register_failed_login();
        usleep(ADMIN_LOGIN_FAILURE_DELAY_MICROSECONDS);
        return false;
    }

    admin_clear_failed_login_state();
    $_SESSION['admin_authenticated'] = true;
    $_SESSION['admin_session_fp'] = admin_session_fingerprint();
    try {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    } catch (Throwable) {
        unset($_SESSION['admin_csrf']);
    }
    session_regenerate_id(true);

    return true;
}

function admin_logout(): void
{
    admin_start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'] ?? '/', $params['domain'] ?? '', (bool) ($params['secure'] ?? false), (bool) ($params['httponly'] ?? true));
    }
    session_destroy();
}

function admin_csrf_token(): string
{
    admin_start_session();
    if (empty($_SESSION['admin_csrf']) || !is_string($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf'];
}

function admin_verify_csrf(string $token): bool
{
    admin_start_session();
    if (empty($_SESSION['admin_csrf']) || !is_string($_SESSION['admin_csrf'])) {
        return false;
    }

    return hash_equals($_SESSION['admin_csrf'], $token);
}
