<?php
include_once('../core/connect_core.php');
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['ids']) || !is_array($data['ids']) || empty($data['ids'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid or missing message IDs']);
    exit;
}

try {
    $placeholders = implode(',', array_fill(0, count($data['ids']), '?'));
    $stmt = $conn->prepare("UPDATE smilo_contact_msg SET status = 0 WHERE id IN ($placeholders)");
    $stmt->execute($data['ids']);

    echo json_encode([
        'status' => 'success',
        'updated' => $stmt->rowCount()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'DB error: ' . $e->getMessage()
    ]);
}

?>