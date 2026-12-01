<?php
require __DIR__ . '/auth.php';
header('Cache-Control: private, no-store');
if (!bervas_ai_session()) {
    http_response_code(503);
    exit('The editor is temporarily unavailable. Please try again later.');
}
if (bervas_ai_logged_in()) {
    header('Location: /', true, 303);
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!bervas_ai_valid_csrf($_POST['csrf'] ?? null)) { http_response_code(400); $error='Invalid request. Reload and try again.'; }
    elseif (($_SESSION['bervas_login_attempts'] ?? 0) >= 8 && time() - ($_SESSION['bervas_login_first'] ?? 0) < 900) { http_response_code(429); $error='Too many attempts. Try again in 15 minutes.'; }
    else {
        if (time() - ($_SESSION['bervas_login_first'] ?? 0) >= 900) { $_SESSION['bervas_login_attempts']=0; $_SESSION['bervas_login_first']=time(); }
        $_SESSION['bervas_login_attempts'] = ($_SESSION['bervas_login_attempts'] ?? 0) + 1;
        $users = json_decode((string)@file_get_contents(BERVAS_AI_STORAGE . '/users.json'), true);
        $user = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = is_string($user) ? $user : '';
        $hash = is_array($users) ? ($users[$user]['password_hash'] ?? '') : '';
        if (is_string($hash) && $hash !== '' && is_string($password) && password_verify($password, $hash)) {
            if (!session_regenerate_id(true)) {
                http_response_code(503);
                exit('The editor is temporarily unavailable. Please try again later.');
            }
            $_SESSION = [
                'bervas_editor_user' => $user,
                'bervas_ai_csrf' => bin2hex(random_bytes(32)),
            ];
            session_write_close();
            header('Location: /', true, 303);
            exit;
        }
        $error='Incorrect username or password.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Editor login — Bervas Marine</title><link rel="stylesheet" href="/assets/ai-editor/assets/editor.css?v=2026120102"></head>
<body class="bervas-login-page"><main class="bervas-login-card"><h1>Bervas Marine</h1><p>Website editor login</p>
<?php if ($error): ?><p role="alert" class="bervas-error"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars(bervas_ai_csrf(), ENT_QUOTES, 'UTF-8')?>"><label>Username<input name="username" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button type="submit">Sign in</button></form><a href="/">Back to website</a></main></body></html>
