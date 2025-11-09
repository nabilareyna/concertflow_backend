<?php
require_once '../../init.php';
require_once '../../Database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['event_id']) || !isset($data['name']) || !isset($data['price'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Invalid or missing fields']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("
    INSERT INTO tickets (event_id, name, price, stock, sold, status)
    VALUES (?, ?, ?, ?, 0, ?)
  ");
  $stmt->execute([
    isset($data['event_id']) ? $data['event_id'] : null,
    isset($data['name']) ? $data['name'] : null,
    isset($data['price']) ? $data['price'] : 0,
    isset($data['stock']) ? $data['stock'] : 0,
    isset($data['status']) ? $data['status'] : 'active'
  ]);

  echo json_encode([
    'status' => 'success',
    'message' => 'Ticket created',
    'id' => $db->lastInsertId()
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
