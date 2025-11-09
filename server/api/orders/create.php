<?php
require_once '../init.php';
require_once '../Database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['event_id']) || !isset($data['customer']) || !isset($data['items'])) {
  http_response_code(400);
  echo json_encode(['status'=>'error','message'=>'Invalid or missing fields']);
  exit;
}

try {
  $db = Database::getConnection();
  $db->beginTransaction();

  // Ambil data customer
  $cust = $data['customer'];
  $email = isset($cust['email']) ? trim($cust['email']) : null;
  $name = isset($cust['name']) ? trim($cust['name']) : null;
  $phone = isset($cust['phone']) ? trim($cust['phone']) : null;

  if (!$email) {
    throw new Exception("Customer email required");
  }

  // Cek apakah customer udah ada
  $stmt = $db->prepare("SELECT id FROM customers WHERE email = ?");
  $stmt->execute([$email]);
  $customer = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($customer) {
    $customer_id = $customer['id'];
  } else {
    // Insert customer baru
    $ins = $db->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
    $ins->execute([$name, $email, $phone]);
    $customer_id = $db->lastInsertId();
  }

  // Generate order code unik
  $order_code = "ORD" . time();

  // Hitung total
  $total = 0;
  foreach ($data['items'] as $item) {
    $stmt = $db->prepare("SELECT price, stock, sold FROM tickets WHERE id = ?");
    $stmt->execute([$item['ticket_id']]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$ticket) {
      throw new Exception("Ticket not found (ID: " . $item['ticket_id'] . ")");
    }
    if ($ticket['stock'] - $ticket['sold'] < $item['qty']) {
      throw new Exception("Not enough stock for ticket ID " . $item['ticket_id']);
    }
    $total += $ticket['price'] * $item['qty'];
  }

  // Insert order
  $stmt = $db->prepare("
    INSERT INTO orders (order_code, event_id, customer_id, total_amount, status, created_at)
    VALUES (?, ?, ?, ?, 'pending', NOW())
  ");
  $stmt->execute([$order_code, $data['event_id'], $customer_id, $total]);
  $order_id = $db->lastInsertId();

  // Insert order items dan update stok tiket
  foreach ($data['items'] as $item) {
    $qty = intval($item['qty']);
    $ticket_id = intval($item['ticket_id']);

    // Insert order item
    $stmt = $db->prepare("
      INSERT INTO order_items (order_id, ticket_id, qty, price)
      SELECT ?, ?, ?, price FROM tickets WHERE id = ?
    ");
    $stmt->execute([$order_id, $ticket_id, $qty, $ticket_id]);

    // Update stok tiket
    $upd = $db->prepare("UPDATE tickets SET sold = sold + ? WHERE id = ?");
    $upd->execute([$qty, $ticket_id]);
  }

  $db->commit();

  echo json_encode([
    'status' => 'success',
    'message' => 'Order created successfully',
    'data' => [
      'order_id' => $order_id,
      'order_code' => $order_code,
      'total_amount' => $total
    ]
  ]);
} catch (Exception $e) {
  $db->rollBack();
  http_response_code(500);
  echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
