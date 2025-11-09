<?php
require_once '../init.php';   // ini WAJIB
require_once '../Database.php';


ini_set('display_errors', 1);
error_reporting(E_ALL);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','code'=>400,'message'=>'Missing event ID']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("SELECT * FROM events WHERE id = ?");
  $stmt->execute([$id]);
  $event = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$event) {
    http_response_code(404);
    echo json_encode(['status'=>'error','code'=>404,'message'=>'Event not found']);
    exit;
  }

  echo json_encode(['status'=>'success','code'=>200,'message'=>'Event detail','data'=>$event]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','code'=>500,'message'=>'Server error']);
}
