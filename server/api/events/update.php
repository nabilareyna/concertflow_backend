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
  $stmt = $db->prepare("
    UPDATE events
    SET title=?, slug=?, venue=?, start_datetime=?, end_datetime=?, description=?, capacity=?, status=?, updated_at=NOW()
    WHERE id=?
  ");
  $slug = strtolower(preg_replace('/\s+/', '-', trim($data['title'])));
  $stmt->execute([
  isset($data['title']) ? $data['title'] : null,
  $slug,
  isset($data['venue']) ? $data['venue'] : null,
  isset($data['start_datetime']) ? $data['start_datetime'] : null,
  isset($data['end_datetime']) ? $data['end_datetime'] : null,
  isset($data['description']) ? $data['description'] : null,
  isset($data['capacity']) ? $data['capacity'] : 0,
  isset($data['status']) ? $data['status'] : 'draft',
  $id
]);


  echo json_encode(['status'=>'success','message'=>'Event updated']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
