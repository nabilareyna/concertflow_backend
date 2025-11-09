<?php
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';

header("Access-Control-Allow-Origin: $origin");
header("Vary: Origin"); // supaya browser ngerti ini dinamis
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header('Content-Type: application/json; charset=utf-8');

// ini penting: handle preflight request biar gak mental
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    echo json_encode(['status' => 'ok', 'message' => 'CORS preflight passed']);
    exit;
}

ini_set('session.cookie_samesite', 'None');
ini_set('session.cookie_secure', '0'); // jangan 1 kalau belum pakai https
ini_set('session.cookie_path', '/');

if (PHP_VERSION_ID < 70300) {
  session_set_cookie_params(0, '/; samesite=None');
}
