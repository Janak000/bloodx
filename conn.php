<?php
/**
 * Database connection.
 *
 * Local development keeps the original defaults (localhost / root / blood_donation).
 * On Vercel (or any host) set these environment variables instead:
 *
 *   DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD
 *
 * A single MYSQL_URL / DATABASE_URL (mysql://user:pass@host:port/database) also works.
 *
 * When no database is reachable, $conn is null and pages fall back to a
 * database-free "demo" view instead of crashing.
 */

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = (int) (getenv('DB_PORT') ?: 3306);
$db_name = getenv('DB_NAME') ?: 'blood_donation';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASSWORD');
if ($db_pass === false) {
    $db_pass = '';
}

$db_url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL');
if ($db_url) {
    $parts = parse_url($db_url);
    if ($parts) {
        $db_host = $parts['host'] ?? $db_host;
        $db_port = (int) ($parts['port'] ?? $db_port);
        $db_user = isset($parts['user']) ? urldecode($parts['user']) : $db_user;
        $db_pass = isset($parts['pass']) ? urldecode($parts['pass']) : $db_pass;
        $db_name = isset($parts['path']) ? ltrim($parts['path'], '/') : $db_name;
    }
}

// Keep failures quiet (no warnings in production) and short.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

if (!$conn) {
    $conn = null;
    $db_error = 'The database is not connected yet.';
} else {
    @mysqli_set_charset($conn, 'utf8mb4');
}
?>
