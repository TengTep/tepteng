<?php
/**
 * Vercel Serverless PHP Front Controller
 * Routes root *.php and admin/*.php requests safely to their target files.
 */
$route = $_GET['__route'] ?? 'index.php';
unset($_GET['__route']);

$route = ltrim(str_replace('\\', '/', (string)$route), '/');
if ($route === '' || $route === 'admin' || $route === 'admin/') {
    $route = ($route === '') ? 'index.php' : 'admin/index.php';
}

if (strpos($route, '..') !== false || !preg_match('/^(admin\/)?[a-zA-Z0-9_-]+\.php$/', $route)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$target = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $route);
if (!is_file($target)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

chdir(dirname($target));
require $target;
