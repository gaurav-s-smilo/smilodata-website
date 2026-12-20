<?php
// Enable full error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('core/main-core.php'); 
date_default_timezone_set('Asia/Kolkata');

// Read JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Debug log input (optional - remove in production)
file_put_contents(__DIR__ . '/debug_log.txt', print_r($data, true));

// Check required fields
if (!isset($data['name'], $data['email'], $data['service'], $data['message'])) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required fields."]);
    exit;
}

// Sanitize inputs
$name     = trim($data['name']);
$email    = trim($data['email']);
$phone    = isset($data['contact']) ? trim($data['contact']) : '';
$intent   = trim($data['service']);
$message  = trim($data['message']);
$page     = isset($data['page']) ? trim($data['page']) : '';
$url      = isset($data['pageUrl']) ? trim($data['pageUrl']) : '';
$fav      = isset($data['serviceType']) ? trim($data['serviceType']) : '';
$created  = date('Y-m-d H:i:s');

try {
    // Ensure DB connection is valid
    if (!isset($conn) || !$conn) {
        throw new Exception("Database connection failed.");
    }

    // Check if customer already exists
    $stmt = $conn->prepare("SELECT id FROM smilo_customer WHERE name = ? AND email = ? AND phone = ? LIMIT 1");
    $stmt->execute([$name, $email, $phone]);
    $existing = $stmt->fetch();

    if ($existing) {
        $cst_id = $existing['id'];
    } else {
        // Insert into smilo_customer
        $stmt = $conn->prepare("
            INSERT INTO smilo_customer (name, email, phone, created, comment, customer_type, status)
            VALUES (?, ?, ?, ?, '', 'lead', 1)
        ");
        $stmt->execute([$name, $email, $phone, $created]);
        $cst_id = $conn->lastInsertId();
    }

    // Insert into smilo_contact_msg
    $stmt = $conn->prepare("
        INSERT INTO smilo_contact_msg (created, cst_id, intent, message, comment, tag, status, page, url, fav)
        VALUES (?, ?, ?, ?, '', '', 1, ?, ?, ?)
    ");
    $stmt->execute([$created, $cst_id, $intent, $message, $page, $url, $fav]);

    // Respond to frontend
    echo json_encode(["success" => "Message sent successfully."]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "DB Error: " . $e->getMessage()]);
}
?>
