<?php
require_once '../../init.php';
require_once '../../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing ticket id']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("SELECT * FROM tickets WHERE id = ? LIMIT 1");
  $stmt->execute([$id]);
  $t = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$t) {
    http_response_code(404);
    echo json_encode(['status'=>'error','message'=>'Ticket not found']);
    exit;
  }
  echo json_encode(['status'=>'success','data'=>$t]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
