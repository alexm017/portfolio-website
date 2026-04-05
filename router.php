<?php
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rtrim($uri, '/');
$uri = $uri === '' ? '/' : $uri;

if ($uri === '/index.php') {
    header('Location: /', true, 301);
    exit;
}

require_once __DIR__ . '/app/core/admin-auth.php';
$adminRoute = admin_dashboard_path();

$legacyRoutes = [
    '/about.php' => '/about',
    '/achievements.php' => '/achievements',
    '/competitions-diplomas.php' => '/competitions-diplomas',
    '/projects.php' => '/projects',
    '/writeups.php' => '/writeups',
    '/admin.php' => $adminRoute,
];

if (isset($legacyRoutes[$uri])) {
    $target = $legacyRoutes[$uri];
    if ($uri === '/writeups.php' && isset($_GET['post']) && is_string($_GET['post']) && $_GET['post'] !== '') {
        $target = '/writeups/' . rawurlencode($_GET['post']);
    } elseif ($uri === '/projects.php' && isset($_GET['project']) && is_string($_GET['project']) && $_GET['project'] !== '') {
        $target = '/projects/' . rawurlencode($_GET['project']);
    }
    header('Location: ' . $target, true, 301);
    exit;
}

if (preg_match('#^/(?:pages|app|tmp)(?:/|$)#', $uri) === 1) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

if ($uri === '/projects/zerosec') {
    header('Location: /projects/aegislab', true, 301);
    exit;
}

$filePath = __DIR__ . $uri;
if ($uri !== '/' && is_file($filePath)) {
    return false;
}

if (preg_match('#^/writeups/([a-zA-Z0-9_-]+)$#', $uri, $matches) === 1) {
    $_GET['post'] = $matches[1];
    require __DIR__ . '/pages/writeups.php';
    exit;
}

if (preg_match('#^/projects/([a-zA-Z0-9_-]+)$#', $uri, $matches) === 1) {
    $_GET['project'] = $matches[1];
    require __DIR__ . '/pages/projects.php';
    exit;
}

$routes = [
    '/' => '/pages/home.php',
    '/about' => '/pages/about.php',
    '/achievements' => '/pages/achievements.php',
    '/competitions-diplomas' => '/pages/competitions-diplomas.php',
    '/projects' => '/pages/projects.php',
    '/writeups' => '/pages/writeups.php',
    $adminRoute => '/pages/admin.php',
];

if (isset($routes[$uri])) {
    require __DIR__ . $routes[$uri];
    exit;
}

http_response_code(404);
echo '404 Not Found';
