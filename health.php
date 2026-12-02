<?php
declare(strict_types=1);

/**
 * Magics API - Public Health Check
 *
 * First endpoint for verifying connectivity from ESP32/Wokwi.
 * Returns only non-sensitive service status and UTC server time.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');

    echo json_encode([
        'ok' => false,
        'error' => 'method_not_allowed',
        'allowed_methods' => ['GET'],
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

http_response_code(200);

echo json_encode([
    'ok' => true,
    'service' => 'magics-api',
    'status' => 'online',
    'version' => '0.1.0',
    'timestamp' => gmdate('c'),
    'timezone' => 'UTC',
], JSON_UNESCAPED_SLASHES);
