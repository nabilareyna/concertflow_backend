<?php
require_once '../init.php';
require_once '../Database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['name'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Invalid data']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("INSERT INTO artists (name, bio, genre, contact) VALUES (?, ?, ?, ?)");
  $stmt->execute([
    $data['name'],
    $data['bio'] ?? null,
    $data['genre'] ?? null,
    $data['contact'] ?? null
  ]);
  echo json_encode(['status'=>'success','message'=>'Artist added','id'=>$db->lastInsertId()]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
