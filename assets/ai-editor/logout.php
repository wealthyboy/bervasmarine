<?php
require __DIR__ . '/auth.php';
header('Cache-Control: private, no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
if (!bervas_ai_logged_in()) {
    header('Location: /', true, 303);
    exit;
}
if (!bervas_ai_valid_csrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token.');
}
$_SESSION=[];
if (ini_get('session.use_cookies')) {
    $p=session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-3600,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>$p['samesite']]);
}
session_destroy();
header('Location: /', true, 303);
exit;
