<?php
require_once '../../init.php';
require_once '../../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing ticket ID']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("DELETE FROM tickets WHERE id = ?");
  $stmt->execute([$id]);

  echo json_encode(['status'=>'success','message'=>'Ticket deleted']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
