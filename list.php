<?php
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

$result = $mysqli->query('SELECT id, content, created_at FROM messages ORDER BY id DESC');

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
