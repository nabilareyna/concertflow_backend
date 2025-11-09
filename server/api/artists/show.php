<?php
require_once '../init.php';
require_once '../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing artist ID']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("SELECT * FROM artists WHERE id = ?");
  $stmt->execute([$id]);
  $artist = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$artist) {
    http_response_code(404);
    echo json_encode(['status'=>'error','message'=>'Artist not found']);
    exit;
  }

  echo json_encode(['status'=>'success','data'=>$artist]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
