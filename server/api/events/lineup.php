<?php
require_once '../init.php';
require_once '../Database.php';

$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
if (!$event_id) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Missing event ID']);
  exit;
}

try {
  $db = Database::getConnection();
  $stmt = $db->prepare("
    SELECT 
      ae.id,
      a.id AS artist_id,
      a.name AS artist_name,
      a.genre,
      a.contact,
      ae.lineup_order,
      ae.performance_time,
      ae.stage
    FROM artist_event ae
    JOIN artists a ON a.id = ae.artist_id
    WHERE ae.event_id = ?
    ORDER BY ae.performance_time ASC, ae.lineup_order ASC
  ");
  $stmt->execute([$event_id]);
  $lineup = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['status'=>'success','data'=>$lineup]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
