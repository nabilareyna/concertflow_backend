<?php
require_once '../init.php';
require_once '../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = json_decode(file_get_contents('php://input'), true);

if (!$id || !isset($data['status'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing order ID or payment status']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
  $stmt->execute([$data['status'], $id]);

  echo json_encode(['status'=>'success','message'=>'Payment status updated']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
