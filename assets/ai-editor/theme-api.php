<?php
declare(strict_types=1);
require_once __DIR__ . '/theme.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');

function bervas_theme_reply(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES);
    exit;
}

function bervas_theme_agent_token(): string
{
    $token = getenv('BERVAS_AI_AGENT_TOKEN');
    if (!$token) {
        // Use the already-configured private systemd environment file; never source it as shell.
        $path = getenv('BERVAS_AI_AGENT_ENV') ?: '/home/forge/ai-agent/config/.env';
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines ?: [] as $line) {
            if (preg_match('/^\s*AGENT_API_TOKEN\s*=(.*)$/D', $line, $match)) {
                $token = trim(trim($match[1]), "\"'");
                break;
            }
        }
    }
    if (!is_string($token) || !preg_match('/\A[!-~]{16,256}\z/', $token)) {
        throw new RuntimeException('Agent token is unavailable.');
    }
    return $token;
}

function bervas_theme_generate(string $instruction, array $settings, array $schema): array
{
    $instruction = 'Understand normal language, shorthand and typos; preserve explicitly quoted replacement copy. If the intended target is unclear, make no change. To blank ordinary copy, use [[BERVAS_EMPTY_COPY]] as the whole field value. That marker in current copy means blank. Keep using HIDDEN for phone numbers.' . "\n\n" . $instruction;
    if (strlen($instruction) > 4000) bervas_theme_reply(422, ['error' => 'This message exceeds the AI service limit. Split it into shorter messages. No changes were made.']);
    // Keep all copy and layout fields when the worker's field cap is reached.
    $content = array_filter($schema, static fn (array $field): bool => in_array($field['type'], ['copy', 'blocks'], true));
    $schema = array_slice($content + $schema, 0, 64, true);
    $settings = array_intersect_key($settings, $schema);
    foreach ($settings as $key => $value) {
        if ($schema[$key]['type'] === 'copy' && $value === '') $settings[$key] = BERVAS_EMPTY_COPY;
    }
    $port = getenv('BERVAS_AI_AGENT_PORT') ?: '8787';
    if (!ctype_digit($port) || (int)$port < 1024 || (int)$port > 65535 || !function_exists('curl_init')) {
        throw new RuntimeException('Agent transport is unavailable.');
    }
    $handle = curl_init('http://127.0.0.1:' . $port . '/v1/bervas-theme');
    $response = '';
    curl_setopt_array($handle, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'instruction' => $instruction,
            'settings' => (object)$settings,
            'schema' => (object)$schema,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . bervas_theme_agent_token()],
        CURLOPT_PROXY => '',
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT => 52,
        CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$response): int {
            if (strlen($response) + strlen($chunk) > 65536) {
                return 0;
            }
            $response .= $chunk;
            return strlen($chunk);
        },
    ]);
    $sent = curl_exec($handle);
    $status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    curl_close($handle);
    if ($status === 429) {
        bervas_theme_reply(429, ['error' => 'The editor is processing another live change. Try again shortly.']);
    }
    if ($sent === false || $status !== 200) {
        error_log('Bervas AI theme service request failed: HTTP ' . $status);
        bervas_theme_reply(502, ['error' => 'AI editing is temporarily unavailable. No live changes were made.']);
    }
    $proposal = json_decode($response, true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($proposal) || !isset($proposal['summary'], $proposal['settings'])
        || !is_string($proposal['summary']) || !is_array($proposal['settings'])) {
        throw new UnexpectedValueException('Malformed theme proposal.');
    }
    foreach ($proposal['settings'] as $key => $value) {
        if (!isset($schema[$key])) throw new UnexpectedValueException('Out-of-scope proposal.');
        if (!is_string($value) || !str_contains($value, BERVAS_EMPTY_COPY)) continue;
        if ($schema[$key]['type'] !== 'copy' || $value !== BERVAS_EMPTY_COPY) throw new UnexpectedValueException('Invalid empty copy marker.');
        $proposal['settings'][$key] = in_array($key, bervas_theme_phone_keys(), true) ? 'HIDDEN' : '';
    }
    return $proposal;
}

function bervas_theme_payload(array $current): array
{
    return [
        'ok' => true,
        'css' => bervas_theme_css($current['settings']),
        'copy' => bervas_theme_copy($current['settings']),
        'canUndo' => $current['can_rollback'],
        'version' => $current['version'],
    ];
}

if (!bervas_ai_logged_in()) {
    bervas_theme_reply(401, ['error' => 'Sign in again to use the editor.']);
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $current = bervas_theme_current();
    if ($method === 'GET') {
        bervas_theme_reply(200, bervas_theme_payload($current));
    }
    if ($method !== 'POST') {
        header('Allow: GET, POST');
        bervas_theme_reply(405, ['error' => 'Method not supported.']);
    }
    if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) !== 'application/json') {
        bervas_theme_reply(415, ['error' => 'Expected a JSON request.']);
    }
    $body = file_get_contents('php://input', false, null, 0, 12289);
    if ($body === false || strlen($body) > 12288) {
        bervas_theme_reply(413, ['error' => 'Request is too large.']);
    }
    try {
        $data = json_decode($body, true, 12, JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        bervas_theme_reply(400, ['error' => 'Invalid JSON request.']);
    }
    if (!is_array($data) || !bervas_ai_valid_csrf($data['csrf'] ?? null)) {
        bervas_theme_reply(403, ['error' => 'Refresh the page and try again.']);
    }
    if (!is_string($data['action'] ?? null)) {
        bervas_theme_reply(400, ['error' => 'Unknown editor action.']);
    }
    switch ($data['action']) {
        case 'apply':
            $instruction = is_string($data['instruction'] ?? null) ? trim($data['instruction']) : '';
            if ($instruction === '') {
                bervas_theme_reply(422, ['error' => 'Describe what you want to change.']);
            }
            $page = $data['page'] ?? 'home';
            if (!is_string($page) || !isset(bervas_theme_page_catalog()[$page])) {
                bervas_theme_reply(422, ['error' => 'Open an editable public page and try again.']);
            }
            $schema = bervas_theme_scope_schema($page);
            $user = $_SESSION['bervas_editor_user'];
            $lastPhone = $_SESSION['bervas_editor_last_phone'] ?? null;
            session_write_close();
            $proposal = bervas_theme_bold_proposal($page, $instruction, $current['settings'], is_string($lastPhone) ? $lastPhone : null);
            if ($proposal === null) {
                $schema = array_diff_key($schema, array_flip(array_merge(bervas_theme_phone_weight_keys(), bervas_theme_site_weight_keys())));
                $proposal = bervas_theme_generate($instruction, $current['settings'], $schema);
            }
            if (array_diff_key($proposal['settings'], $schema)) {
                throw new UnexpectedValueException('Out-of-scope edit.');
            }
            $settings = bervas_theme_validate(array_replace($current['settings'], $proposal['settings']));
            if (!bervas_ai_logged_in() || $_SESSION['bervas_editor_user'] !== $user
                || !bervas_ai_valid_csrf($data['csrf'])) {
                bervas_theme_reply(401, ['error' => 'Sign in again to use the editor.']);
            }
            $latest = bervas_theme_current();
            if ($latest['version'] !== $current['version']) {
                bervas_theme_reply(409, ['error' => 'The live theme changed while AI was working. Try your request again.']);
            }
            if ($settings === $current['settings']) {
                bervas_theme_reply(200, bervas_theme_payload($current) + [
                    'message' => 'No live change. The proposal did not change any editable fields.',
                    'applied' => false,
                ]);
            }
            $current = bervas_theme_publish($current['version'], $settings);
            $phoneChanges = array_intersect(bervas_theme_phone_keys(), array_keys($proposal['settings']));
            if ($page === 'contact' && (isset($proposal['phone']) || count($phoneChanges) === 1)) {
                $_SESSION['bervas_editor_last_phone'] = $proposal['phone'] ?? reset($phoneChanges);
            }
            bervas_theme_reply(200, bervas_theme_payload($current) + [
                'message' => 'Published live. The submitted changes were saved.',
                'applied' => true,
                'reloadContact' => bervas_theme_contact_phones_changed($latest['settings'], $current['settings']),
                'reload' => bervas_theme_blocks($current['settings']) !== bervas_theme_blocks($latest['settings']),
                'layoutChanged' => bervas_theme_layout_changes($latest['settings'], $current['settings']),
            ]);
            break;
        case 'undo':
            if (!is_string($data['version'] ?? null) || !hash_equals($current['version'], $data['version'])) {
                bervas_theme_reply(409, ['error' => 'The live theme changed. Reload before undoing a change.']);
            }
            if (!$current['can_rollback']) {
                bervas_theme_reply(409, ['error' => 'There is no published editor change to undo.']);
            }
            $before = $current['settings'];
            $current = bervas_theme_rollback($current['version']);
            bervas_theme_reply(200, bervas_theme_payload($current) + [
                'message' => 'The previous live version has been restored.',
                'reload' => bervas_theme_blocks($current['settings']) !== bervas_theme_blocks($before),
                'layoutChanged' => bervas_theme_layout_changes($before, $current['settings']),
                'reloadContact' => bervas_theme_contact_phones_changed($before, $current['settings']),
            ]);
            break;
        default:
            bervas_theme_reply(400, ['error' => 'Unknown editor action.']);
    }
} catch (DomainException $error) {
    bervas_theme_reply(409, ['error' => 'The live theme changed. Reload the page and try again.']);
} catch (InvalidArgumentException | JsonException | UnexpectedValueException $error) {
    bervas_theme_reply(422, ['error' => 'The AI returned an unsupported edit. No live changes were made.']);
} catch (Throwable $error) {
    error_log('Bervas theme editor failure: ' . get_class($error));
    bervas_theme_reply(500, ['error' => 'The editor could not complete this request.']);
}
