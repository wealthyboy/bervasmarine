<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/auth.php';
if (posix_geteuid() === 0) { fwrite(STDERR, "Run as forge, not root: sudo -u forge php assets/ai-editor/setup-cli.php\n"); exit(1); }
$base = BERVAS_AI_STORAGE;
foreach ([$base, "$base/sessions", "$base/uploads", "$base/history"] as $dir) {
    if (!is_dir($dir) && !mkdir($dir, 0700, true)) { fwrite(STDERR, "Cannot create $dir\n"); exit(1); }
    chmod($dir, 0700);
}
$users = "$base/users.json";
if (is_file($users)) { fwrite(STDERR, "Users already configured. Refusing to overwrite.\n"); exit(1); }
fwrite(STDOUT, "Choose editor username: ");
$name = trim((string)fgets(STDIN));
if (!preg_match('/^[a-zA-Z0-9_-]{3,40}$/', $name)) { fwrite(STDERR, "Username must be 3-40 letters, digits, _ or -.\n"); exit(1); }
fwrite(STDOUT, "Choose password (input visible): ");
$password = rtrim((string)fgets(STDIN), "\r\n");
if (strlen($password) < 14) { fwrite(STDERR, "Password must be at least 14 characters.\n"); exit(1); }
$data = json_encode([$name => ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]], JSON_PRETTY_PRINT);
if (file_put_contents($users, $data, LOCK_EX) === false) { fwrite(STDERR, "Cannot write users.\n"); exit(1); }
chmod($users, 0600);
fwrite(STDOUT, "Editor account created. Password is not stored in plaintext.\n");
