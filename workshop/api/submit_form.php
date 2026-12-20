
<?php

include_once('../core/connect_core.php');

// Parse JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate fields
if (
  empty($data['name']) ||
  empty($data['email']) ||
  empty($data['phone']) ||
  empty($data['country_code']) ||
  empty($data['intent']) ||
  empty($data['message'])
) {
  http_response_code(400);
  json_encode(['success' => false, 'error' => 'All fields are required.']);
  exit;
}

$name    = trim($data['name']);
$email   = trim($data['email']);
$phone   = trim($data['country_code']) . trim($data['phone']);
$intent  = trim($data['intent']);
$message = trim($data['message']);
$created = date('Y-m-d H:i:s');


try {
  // Check if customer already exists
  $stmt = $conn->prepare("SELECT id FROM smilo_customer WHERE name = ? AND email = ? AND phone = ? LIMIT 1");
  $stmt->execute([$name, $email, $phone]);
  $existing = $stmt->fetch();

  if ($existing) {
    $cst_id = $existing['id'];
  } else {
    // Insert new customer
    $stmt = $conn->prepare("
      INSERT INTO smilo_customer (name, email, phone, created, comment, customer_type, status)
      VALUES (?, ?, ?, ?, '', 'lead', 1)
    ");
    $stmt->execute([$name, $email, $phone, $created]);
    $cst_id = $conn->lastInsertId();
  }

  // Insert message
  $stmt = $conn->prepare("
    INSERT INTO smilo_contact_msg (created, cst_id, intent, message, comment, tag, status, page, url)
    VALUES (?, ?, ?, ?, '', '', 1, '', '')
  ");
  $stmt->execute([$created, $cst_id, $intent, $message]);

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>