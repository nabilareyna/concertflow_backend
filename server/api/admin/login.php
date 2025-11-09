<?php
require_once '../init.php';
require_once '../Database.php';

session_start();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['email']) || !isset($data['password'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Email or password missing']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
  $stmt->execute([$data['email']]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$admin || !password_verify($data['password'], $admin['password'])) {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Invalid credentials']);
    exit;
  }

  $_SESSION['admin_id'] = $admin['id'];
  $_SESSION['admin_name'] = $admin['name'];
  $_SESSION['admin_email'] = $admin['email'];
  $_SESSION['admin_role'] = $admin['role'];

  echo json_encode([
    'status' => 'success',
    'message' => 'Login successful',
    'admin' => [
      'id' => $admin['id'],
      'name' => $admin['name'],
      'email' => $admin['email'],
      'role' => $admin['role']
    ]
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
