<?php
require_once '../init.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  http_response_code(401);
  echo json_encode(['status'=>'error','message'=>'Not logged in']);
  exit;
}

echo json_encode([
  'status' => 'success',
  'data' => [
    'id' => $_SESSION['admin_id'],
    'name' => $_SESSION['admin_name'],
    'email' => $_SESSION['admin_email'],
    'role' => $_SESSION['admin_role']
  ]
]);
