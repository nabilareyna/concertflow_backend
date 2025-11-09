<?php
require_once '../../init.php';
require_once '../../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = json_decode(file_get_contents('php://input'), true);
if (!$id || !$data) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing ID or invalid data']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("
    UPDATE tickets 
    SET name = ?, price = ?, stock = ?, status = ?
    WHERE id = ?
  ");
  $stmt->execute([
    isset($data['name']) ? $data['name'] : null,
    isset($data['price']) ? $data['price'] : 0,
    isset($data['stock']) ? $data['stock'] : 0,
    isset($data['status']) ? $data['status'] : 'active',
    $id
  ]);

  echo json_encode(['status'=>'success','message'=>'Ticket updated']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
