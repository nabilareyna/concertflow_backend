<?php
require_once '../init.php';
require_once '../Database.php';

try {
  $db = Database::getConnection();

  $event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : null;
  $email = isset($_GET['email']) ? $_GET['email'] : null;

  $query = "
    SELECT 
      o.id, 
      o.order_code, 
      o.event_id, 
      e.title AS event_title,
      c.name AS customer_name,
      c.email AS customer_email,
      c.phone AS customer_phone,
      o.total_amount, 
      o.status, 
      o.created_at
    FROM orders o
    JOIN events e ON e.id = o.event_id
    JOIN customers c ON c.id = o.customer_id
    WHERE 1=1
  ";

  $params = [];

  if ($event_id) {
    $query .= " AND o.event_id = ?";
    $params[] = $event_id;
  }

  if ($email) {
    $query .= " AND c.email = ?";
    $params[] = $email;
  }

  $query .= " ORDER BY o.created_at DESC";
  $stmt = $db->prepare($query);
  $stmt->execute($params);
  $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['status'=>'success','data'=>$orders]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
