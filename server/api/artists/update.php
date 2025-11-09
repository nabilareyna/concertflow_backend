<?php
require_once '../init.php';
require_once '../Database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = json_decode(file_get_contents('php://input'), true);
if (!$id || !$data) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing ID or invalid data']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("UPDATE artists SET name=?, bio=?, genre=?, contact=? WHERE id=?");
  $stmt->execute([
    $data['name'] ?? null,
    $data['bio'] ?? null,
    $data['genre'] ?? null,
    $data['contact'] ?? null,
    $id
  ]);
  echo json_encode(['status'=>'success','message'=>'Artist updated']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
