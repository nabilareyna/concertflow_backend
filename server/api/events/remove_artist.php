<?php
require_once '../init.php';
require_once '../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing lineup ID']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("DELETE FROM artist_event WHERE id = ?");
  $stmt->execute([$id]);
  echo json_encode(['status'=>'success','message'=>'Artist removed from lineup']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
