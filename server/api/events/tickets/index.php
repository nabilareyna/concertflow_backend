<?php
require_once '../../init.php';
require_once '../../Database.php';

// 1) Coba ambil event_id dari query string dulu (preferred)
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// 2) Kalau tidak ada, parse dari REQUEST_URI (support /events/1/tickets/index.php)
if (!$event_id) {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // "/concertflow/server/api/events/1/tickets/index.php"
    $segments = array_values(array_filter(explode('/', $path), function($s){ return $s !== ''; }));
    // cari posisi 'events' lalu ambil next segment sebagai id
    $event_id = 0;
    foreach ($segments as $i => $seg) {
        if ($seg === 'events' && isset($segments[$i+1])) {
            $candidate = intval($segments[$i+1]);
            if ($candidate > 0) {
                $event_id = $candidate;
                break;
            }
        }
    }
}

if (!$event_id) {
    http_response_code(400);
    echo json_encode(['status'=>'error','code'=>400,'message'=>'Missing event ID']);
    exit;
}

try {
    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT id, name, price, stock, sold, status FROM tickets WHERE event_id = ?");
    $stmt->execute([$event_id]);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status'=>'success','code'=>200,'message'=>'Tickets fetched','data'=>$tickets]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','code'=>500,'message'=>'Server error: '.$e->getMessage()]);
}
