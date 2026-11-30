<?php
declare(strict_types=1);
const BERVAS_AI_STORAGE = '/home/forge/.bervas-ai-editor';
function bervas_ai_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $path = BERVAS_AI_STORAGE . '/sessions';
    if (!is_dir($path)) return;
    session_name('bervas_editor');
    session_save_path($path);
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','httponly'=>true,'samesite'=>'Lax']);
    ini_set('session.use_strict_mode', '1');
    session_start();
}
function bervas_ai_logged_in(): bool {
    bervas_ai_session();
    return isset($_SESSION['bervas_editor_user']) && is_string($_SESSION['bervas_editor_user']);
}
function bervas_ai_require(): void {
    if (!bervas_ai_logged_in()) {
        header('Location: /assets/ai-editor/login.php', true, 302);
        exit;
    }
}
function bervas_ai_csrf(): string {
    bervas_ai_session();
    if (empty($_SESSION['bervas_ai_csrf'])) $_SESSION['bervas_ai_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['bervas_ai_csrf'];
}
function bervas_ai_valid_csrf($token): bool {
    return is_string($token) && hash_equals(bervas_ai_csrf(), $token);
}
