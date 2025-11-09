<?php
require_once '../init.php';
require_once '../Database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['event_id']) || !isset($data['artist_id'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing required fields']);
  exit;
}

try {
  $db = Database::getConnection();

  $event_id = intval($data['event_id']);
  $artist_id = intval($data['artist_id']);
  $lineup_order = isset($data['lineup_order']) ? intval($data['lineup_order']) : 0;
  $performance_time = $data['performance_time'] ?? null;
  $stage = $data['stage'] ?? null;

  // cek apakah kombinasi event + artist + performance_time sudah ada
  $check = $db->prepare("
    SELECT id FROM artist_event 
    WHERE event_id = ? AND artist_id = ? AND (performance_time = ? OR (? IS NULL AND performance_time IS NULL))
  ");
  $check->execute([$event_id, $artist_id, $performance_time, $performance_time]);
  $exist = $check->fetch(PDO::FETCH_ASSOC);

  if ($exist) {
    // update data existing
    $upd = $db->prepare("
      UPDATE artist_event 
      SET lineup_order = ?, performance_time = ?, stage = ?
      WHERE id = ?
    ");
    $upd->execute([$lineup_order, $performance_time, $stage, $exist['id']]);
  } else {
    // insert baru
    $ins = $db->prepare("
      INSERT INTO artist_event (event_id, artist_id, lineup_order, performance_time, stage)
      VALUES (?, ?, ?, ?, ?)
    ");
    $ins->execute([$event_id, $artist_id, $lineup_order, $performance_time, $stage]);
  }

  echo json_encode(['status'=>'success','message'=>'Artist lineup updated']);
} catch (PDOException $e) {
  if (str_contains($e->getMessage(), 'Duplicate entry')) {
    http_response_code(409);
    echo json_encode(['status'=>'error','message'=>'Duplicate combination of artist and performance time']);
  } else {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
  }
}
