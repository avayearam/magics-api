<?php
declare(strict_types=1);

// Read-only LED command for the Wokwi teaching device. No private data.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

// Change only this value via a reviewed Git commit and Deploy Manager.
$led = true;

http_response_code(200);
echo json_encode([
    'ok' => true,
    'service' => 'magics-api',
    'device' => 'magics-lab-01',
    'led' => $led,
    'timestamp' => gmdate('c'),
], JSON_UNESCAPED_SLASHES);
