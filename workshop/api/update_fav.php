<?php
include_once('../core/connect_core.php');

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['msg_id']) || !isset($data['fav'])) {
  echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
  exit;
}

 

$msg_id = (int)$data['msg_id'];
$fav = (int)$data['fav'];

try {
  $stmt = $conn->prepare("UPDATE smilo_contact_msg SET fav = :fav WHERE id = :msg_id");
  $stmt->bindParam(':fav', $fav, PDO::PARAM_INT);
  $stmt->bindParam(':msg_id', $msg_id, PDO::PARAM_INT);
  $stmt->execute();
  echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
  echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>