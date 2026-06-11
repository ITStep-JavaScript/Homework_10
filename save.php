<?php
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

$text = trim($_POST['text'] ?? '');

if ($text === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Empty text']);
    exit;
}

$stmt = $mysqli->prepare('INSERT INTO messages (content) VALUES (?)');
$stmt->bind_param('s', $text);
$stmt->execute();
$stmt->close();

echo json_encode(['ok' => true]);
