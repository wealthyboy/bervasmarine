<?php
require __DIR__ . '/auth.php';
bervas_ai_session();
if (bervas_ai_logged_in()) { header('Location: /index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!bervas_ai_valid_csrf($_POST['csrf'] ?? null)) { http_response_code(400); $error='Invalid request. Reload and try again.'; }
    elseif (($_SESSION['bervas_login_attempts'] ?? 0) >= 8 && time() - ($_SESSION['bervas_login_first'] ?? 0) < 900) { http_response_code(429); $error='Too many attempts. Try again in 15 minutes.'; }
    else {
        if (time() - ($_SESSION['bervas_login_first'] ?? 0) >= 900) { $_SESSION['bervas_login_attempts']=0; $_SESSION['bervas_login_first']=time(); }
        $_SESSION['bervas_login_attempts'] = ($_SESSION['bervas_login_attempts'] ?? 0) + 1;
        $users = json_decode((string)@file_get_contents(BERVAS_AI_STORAGE . '/users.json'), true);
        $user = (string)($_POST['username'] ?? '');
        $hash = is_array($users) ? ($users[$user]['password_hash'] ?? '') : '';
        if (is_string($hash) && $hash !== '' && password_verify((string)($_POST['password'] ?? ''), $hash)) {
            session_regenerate_id(true);
            $_SESSION['bervas_editor_user'] = $user;
            unset($_SESSION['bervas_login_attempts'], $_SESSION['bervas_login_first']);
            header('Location: /index.php'); exit;
        }
        $error='Incorrect username or password.';
    }
}
header('Cache-Control: no-store');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Editor login — Bervas Marine</title><link rel="stylesheet" href="/assets/ai-editor/assets/editor.css"></head>
<body class="bervas-login-page"><main class="bervas-login-card"><h1>Bervas Marine</h1><p>Website editor login</p>
<?php if ($error): ?><p role="alert" class="bervas-error"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars(bervas_ai_csrf(), ENT_QUOTES, 'UTF-8')?>"><label>Username<input name="username" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button type="submit">Sign in</button></form><a href="/index.php">Back to website</a></main></body></html>
