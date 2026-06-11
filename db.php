<?php
require __DIR__ . '/config.php';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die('DB connection failed');
}

$mysqli->set_charset('utf8mb4');
