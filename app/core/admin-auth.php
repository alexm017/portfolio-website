<?php
declare(strict_types=1);

const ADMIN_DEFAULT_ROUTE = '/vault-7f3c-admin';
const ADMIN_DEFAULT_HASH = '$2y$10$nqQsk2nyiHZhGS/Luccgr.1zIgReYcNagVdikr2TxGqaXSP39u5Ki';

function admin_config(): array
{
    static $cached = null;
    if (is_array($cached)) {
        return $cached;
    }

    $config = [
        'route' => ADMIN_DEFAULT_ROUTE,
        'password_hash' => ADMIN_DEFAULT_HASH,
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

function admin_using_default_password(): bool
{
    return hash_equals(ADMIN_DEFAULT_HASH, admin_password_hash());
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

    session_name('portfolio_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function admin_is_authenticated(): bool
{
    admin_start_session();

    return !empty($_SESSION['admin_authenticated']);
}

function admin_login(string $password): bool
{
    admin_start_session();
    if (!password_verify($password, admin_password_hash())) {
        return false;
    }

    $_SESSION['admin_authenticated'] = true;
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
