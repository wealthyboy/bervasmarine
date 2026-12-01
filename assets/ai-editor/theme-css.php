<?php
declare(strict_types=1);

require_once __DIR__ . '/theme.php';

header('Content-Type: text/css; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}

try {
    echo bervas_theme_css(bervas_theme_current()['settings']);
} catch (Throwable $error) {
    // The base site stylesheet remains active even if private storage is unavailable.
    error_log('Bervas AI Editor: could not load the published theme.');
}
