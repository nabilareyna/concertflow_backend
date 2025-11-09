<?php
// server/api/events/index.php
require_once '../init.php';
require_once '../Database.php';

try {
    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT id, title, venue, start_datetime, end_datetime, slug FROM events WHERE status='published' ORDER BY start_datetime ASC");
    $stmt->execute();
    $events = $stmt->fetchAll();

    echo json_encode(['status'=>'success','code'=>200,'message'=>'Events fetched','data'=>$events]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','code'=>500,'message'=>'Server error']);
}
