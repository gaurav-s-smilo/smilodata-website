<?php
include_once('../core/connect_core.php');

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit  = isset($_GET['limit'])  ? (int)$_GET['limit']  : 15;

$query = "
  SELECT 
    m.id AS msg_id,
    m.created AS date,
    m.intent,
    m.status,
    m.fav,
    c.name,
    c.email,
    c.phone
  FROM smilo_contact_msg m
  LEFT JOIN smilo_customer c ON m.cst_id = c.id
  WHERE m.status != 0
  ORDER BY m.id DESC
  LIMIT :offset, :limit
";

$stmt = $conn->prepare($query);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Make sure fav is sent as integer (not string)
foreach ($messages as &$msg) {
  $msg['status'] = (int)$msg['status'];
$msg['fav'] = (int)$msg['fav'];
}

header('Content-Type: application/json');
echo json_encode($messages);
?>