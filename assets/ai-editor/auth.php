<?php
declare(strict_types=1);
const BERVAS_AI_SESSION = 'bervas_editor';
define('BERVAS_AI_STORAGE', getenv('BERVAS_AI_STORAGE') ?: '/home/forge/.bervas-ai-editor');

function bervas_ai_session(): bool
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return session_name() === BERVAS_AI_SESSION;
    }

    $path = BERVAS_AI_STORAGE . '/sessions';
    if (headers_sent() || !is_dir($path) || !is_readable($path) || !is_writable($path)) {
        return false;
    }

    session_name(BERVAS_AI_SESSION);
    session_save_path($path);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_cookies', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    return @session_start();
}

function bervas_ai_logged_in(): bool {
    if (session_status() !== PHP_SESSION_ACTIVE && !isset($_COOKIE[BERVAS_AI_SESSION])) {
        return false;
    }

    return bervas_ai_session()
        && isset($_SESSION['bervas_editor_user'])
        && is_string($_SESSION['bervas_editor_user']);
}
function bervas_ai_require(): void {
    if (!bervas_ai_logged_in()) {
        header('Location: /assets/ai-editor/login.php', true, 302);
        exit;
    }
}
function bervas_ai_csrf(): string {
    if (!bervas_ai_session()) {
        throw new RuntimeException('Editor session is unavailable.');
    }
    if (empty($_SESSION['bervas_ai_csrf'])) $_SESSION['bervas_ai_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['bervas_ai_csrf'];
}
function bervas_ai_valid_csrf($token): bool {
    return is_string($token)
        && bervas_ai_session()
        && isset($_SESSION['bervas_ai_csrf'])
        && hash_equals($_SESSION['bervas_ai_csrf'], $token);
}
