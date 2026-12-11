<?php

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['score'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid data']);
    exit;
}

$score = filter_var($data['score'], FILTER_VALIDATE_INT);
if ($score === false || $score < 0 || $score > 100000) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid score']);
    exit;
}

$player = isset($data['player']) ? substr(strip_tags((string)$data['player']), 0, 40) : 'player';
$partner = isset($data['partner']) ? substr(strip_tags((string)$data['partner']), 0, 40) : 'partner';
$entry = [
    'player' => $player,
    'partner' => $partner,
    'score' => $score,
    'saved_at' => gmdate('c')
];

$file = __DIR__ . '/scores.json';
$existing = [];
if (is_file($file)) {
    $decoded = json_decode((string)file_get_contents($file), true);
    if (is_array($decoded)) $existing = $decoded;
}
$existing[] = $entry;

if (file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['message' => 'nie można zapisać.']);
    exit;
}

echo json_encode(['message' => 'Twój wynik sie zapisał. Dzieki za gre misiak! ♡']);
