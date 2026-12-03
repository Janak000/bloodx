<?php
/**
 * Single Vercel entrypoint.
 *
 * Vercel's Hobby plan allows 12 serverless functions per deployment, so all
 * pages are served through this router instead of one function per PHP file.
 */

$root = dirname(__DIR__);

// Keep the original query string (sent=1, mark_seen=1, ...) usable by pages.
$queryString = $_SERVER['QUERY_STRING'] ?? '';
if ($queryString !== '') {
    parse_str($queryString, $query);
    if (isset($query['path'])) {
        unset($query['path']);
    }
    $_GET = $query + $_GET;
}

$path = $_GET['path'] ?? 'home.php';
$path = ltrim((string) $path, '/');

if ($path === '' || substr($path, -1) === '/') {
    $path .= 'home.php';
}

$real = realpath($root . DIRECTORY_SEPARATOR . $path);
$insideRoot = $real && strpos($real, $root . DIRECTORY_SEPARATOR) === 0;
$isPhp = $real && strtolower(pathinfo($real, PATHINFO_EXTENSION)) === 'php';

if (!$insideRoot || !$isPhp || !is_file($real)) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<h1>404</h1><p>Page not found.</p>';
    exit;
}

chdir($root);
require $real;
