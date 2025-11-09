<?php
require_once '../init.php';
require_once '../Database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['title']) || !isset($data['venue'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Invalid or missing fields']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("
    INSERT INTO events (title, slug, venue, start_datetime, end_datetime, description, capacity, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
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
  isset($data['status']) ? $data['status'] : 'draft'
]);


  echo json_encode([
    'status' => 'success',
    'message' => 'Event created',
    'id' => $db->lastInsertId()
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
