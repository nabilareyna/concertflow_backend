<?php
require_once '../init.php';
require_once '../Database.php';

try {
  $db = Database::getConnection();
  $stmt = $db->query("SELECT id, name, genre, contact, created_at FROM artists ORDER BY created_at DESC");
  $artists = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['status'=>'success','data'=>$artists]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
