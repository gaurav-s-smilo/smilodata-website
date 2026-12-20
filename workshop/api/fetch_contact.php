<?php
include_once('../core/connect_core.php');

function fetchContacts($conn, $offset, $limit) {
    $stmt = $conn->prepare("SELECT id, name, email, phone FROM smilo_customer ORDER BY id DESC LIMIT :offset, :limit");
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchTotalContacts($conn) {
    $stmt = $conn->query("SELECT COUNT(*) as total FROM smilo_customer");
    return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;

$contacts = fetchContacts($conn, $offset, $limit);
$total = fetchTotalContacts($conn);

header('Content-Type: application/json');
echo json_encode([
    'total' => $total,
    'data' => $contacts
]);
?>
