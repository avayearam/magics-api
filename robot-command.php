<?php
declare(strict_types=1);

/**
 * Magics Mini Robot - command/state API
 * GET  : read current LED state (safe for ESP32 polling)
 * POST : update LED state (public LED-only simulation lab)
 */
const ROBOT_DEVICE_ID = 'magics-lab-01';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

function robotRespond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function robotStoragePath(): string
{
    return __DIR__ . '/storage/robot-state.json';
}

function robotReadState(): array
{
    $default = ['led' => false, 'updated_at' => null, 'last_seen' => null];
    $path = robotStoragePath();

    if (!is_file($path) || !is_readable($path)) {
        return $default;
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        return $default;
    }

    return [
        'led' => ($decoded['led'] ?? false) === true,
        'updated_at' => is_string($decoded['updated_at'] ?? null) ? $decoded['updated_at'] : null,
        'last_seen' => is_string($decoded['last_seen'] ?? null) ? $decoded['last_seen'] : null,
    ];
}

function robotWriteState(array $state): bool
{
    $directory = __DIR__ . '/storage';

    if (!is_dir($directory) && !@mkdir($directory, 0750, true) && !is_dir($directory)) {
        return false;
    }

    $path = robotStoragePath();
    $temporary = $path . '.' . bin2hex(random_bytes(6)) . '.tmp';
    $json = json_encode($state, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);

    if (!is_string($json) || @file_put_contents($temporary, $json, LOCK_EX) === false) {
        @unlink($temporary);
        return false;
    }

    @chmod($temporary, 0640);
    if (!@rename($temporary, $path)) {
        @unlink($temporary);
        return false;
    }

    return true;
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($method === 'GET') {
    $state = robotReadState();

    robotRespond(200, [
        'ok' => true,
        'service' => 'magics-api',
        'device' => ROBOT_DEVICE_ID,
        'led' => $state['led'],
        'updated_at' => $state['updated_at'],
        'last_seen' => $state['last_seen'],
        'timestamp' => gmdate('c'),
        'server_time' => gmdate('c'),
    ]);
}

if ($method === 'POST') {
    // Prevent ordinary cross-site browser form submissions; no authentication in this LED-only lab.
    if (strtolower(trim(explode(';', (string) ($_SERVER['CONTENT_TYPE'] ?? ''))[0])) !== 'application/json') {
        robotRespond(415, ['ok' => false, 'error' => 'json_required']);
    }
    $rawBody = (string) file_get_contents('php://input', false, null, 0, 2048);
    $payload = json_decode($rawBody, true);

    if (!is_array($payload)) {
        robotRespond(400, ['ok' => false, 'error' => 'invalid_json']);
    }

    if (!array_key_exists('led', $payload) || !is_bool($payload['led'])) {
        robotRespond(422, ['ok' => false, 'error' => 'led_must_be_boolean']);
    }

    $state = robotReadState();
    $state['led'] = $payload['led'];
    $state['updated_at'] = gmdate('c');

    if (!robotWriteState($state)) {
        robotRespond(503, ['ok' => false, 'error' => 'state_storage_unavailable']);
    }

    robotRespond(200, [
        'ok' => true,
        'service' => 'magics-api',
        'device' => ROBOT_DEVICE_ID,
        'led' => $state['led'],
        'updated_at' => $state['updated_at'],
        'timestamp' => $state['updated_at'],
    ]);
}

header('Allow: GET, POST');
robotRespond(405, ['ok' => false, 'error' => 'method_not_allowed']);
