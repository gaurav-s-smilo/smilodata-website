<?php
// /workshop/api/get_messages.php

include_once(__DIR__ . '/../core/connect_core.php');

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit  = isset($_GET['limit'])  ? (int)$_GET['limit']  : 12;

$query = "
  SELECT 
    m.id            AS msg_id,
    m.cst_id        AS cst_id,       -- add cst_id here
    m.created       AS date,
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

try {
  $stmt = $conn->prepare($query);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
  $stmt->execute();

  $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Cast status and fav to integers for consistency
  foreach ($messages as &$msg) {
    $msg['status'] = (int)$msg['status'];
    $msg['fav']    = (int)$msg['fav'];
  }

  header('Content-Type: application/json');
  echo json_encode($messages);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'error'   => 'Failed to fetch messages',
    'details' => $e->getMessage()
  ]);
}
?>
