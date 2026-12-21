<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Access-Control-Allow-Origin: https://humberto24-creator.github.io');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$storageFile = __DIR__ . '/oyentes_diarios.json';
$today = date('Y-m-d');
$vid = isset($_GET['vid']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', substr($_GET['vid'], 0, 64)) : '';

$data = ['date' => $today, 'visitors' => []];
if (file_exists($storageFile)) {
    $raw = json_decode((string)file_get_contents($storageFile), true);
    if (is_array($raw) && ($raw['date'] ?? '') === $today && is_array($raw['visitors'] ?? null)) {
        $data = $raw;
    }
}

if ($vid !== '') {
    $data['visitors'][$vid] = time();
    @file_put_contents($storageFile, json_encode($data), LOCK_EX);
}

echo json_encode([
    'date' => $today,
    'daily' => count($data['visitors'])
]);
