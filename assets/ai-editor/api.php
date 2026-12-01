<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!bervas_ai_logged_in()) { http_response_code(401); echo json_encode(['error'=>'Sign in required']); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'GET') { echo json_encode(['csrf'=>bervas_ai_csrf(), 'status'=>'Chat notes and uploads only; AI editing not connected.']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!bervas_ai_valid_csrf($_POST['csrf'] ?? null)) { http_response_code(403); echo json_encode(['error'=>'Invalid security token']); exit; }
$message = trim((string)($_POST['message'] ?? ''));
if (strlen($message) > 4000) { http_response_code(422); echo json_encode(['error'=>'Message too long']); exit; }
$fileLabels = [];
$uploads = [];
if (isset($_FILES['files']) && is_array($_FILES['files']['name'])) {
    $group = $_FILES['files'];
    foreach ($group['name'] as $i => $name) {
        $uploads[] = ['name'=>$name, 'tmp_name'=>$group['tmp_name'][$i] ?? '', 'error'=>$group['error'][$i] ?? UPLOAD_ERR_NO_FILE, 'size'=>$group['size'][$i] ?? 0];
    }
} elseif (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploads[] = $_FILES['file'];
}
if (count($uploads) > 5) { http_response_code(422); echo json_encode(['error'=>'Maximum 5 attachments']); exit; }
$totalSize = 0;
$types=['pdf'=>['application/pdf'], 'jpg'=>['image/jpeg'], 'jpeg'=>['image/jpeg'], 'png'=>['image/png'], 'webp'=>['image/webp'], 'txt'=>['text/plain'], 'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip']];
foreach ($uploads as $upload) {
    $totalSize += (int)$upload['size'];
    if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 10*1024*1024 || $upload['size'] <= 0 || $totalSize > 30*1024*1024) {
        http_response_code(422); echo json_encode(['error'=>'Upload failed or attachment size limit exceeded']); exit;
    }
    $ext = strtolower(pathinfo((string)$upload['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
    if (!isset($types[$ext]) || !in_array($mime, $types[$ext], true) || !is_uploaded_file($upload['tmp_name'])) {
        http_response_code(422); echo json_encode(['error'=>'Unsupported or invalid file type']); exit;
    }
}
foreach ($uploads as $upload) {
    $ext = strtolower(pathinfo((string)$upload['name'], PATHINFO_EXTENSION));
    $target = BERVAS_AI_STORAGE.'/uploads/'.bin2hex(random_bytes(20)).'.'.$ext;
    if (!move_uploaded_file($upload['tmp_name'], $target)) { http_response_code(500); echo json_encode(['error'=>'Could not save upload']); exit; }
    chmod($target, 0600);
    $fileLabels[] = basename((string)$upload['name']);
}
$fileLabel = $fileLabels[0] ?? null;
if ($message === '' && $fileLabel === null) { http_response_code(422); echo json_encode(['error'=>'Enter a message or attach a file']); exit; }
$entry=['time'=>gmdate('c'),'user'=>$_SESSION['bervas_editor_user'],'message'=>$message,'attachment'=>$fileLabel,'attachments'=>$fileLabels];
$log=BERVAS_AI_STORAGE.'/history/'.date('Y-m-d').'.jsonl';
if (file_put_contents($log, json_encode($entry, JSON_UNESCAPED_SLASHES)."\n", FILE_APPEND|LOCK_EX) === false) { http_response_code(500); echo json_encode(['error'=>'Could not save message']); exit; }
chmod($log, 0600);
echo json_encode(['saved'=>true,'message'=>'Message saved. AI editing will be enabled in the next phase.','attachment'=>$fileLabel,'attachments'=>$fileLabels]);
