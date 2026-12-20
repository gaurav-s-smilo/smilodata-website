<?php
// /workshop/api/fetch_report.php

// 1) Include your DB connection
include_once(__DIR__ . '/../core/connect_core.php');
date_default_timezone_set('Asia/Kolkata');

try {
    // 2) Total number of messages (status != 0)
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_messages 
        FROM smilo_contact_msg 
        WHERE status != 0
    ");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalMessages = (int)$row['total_messages'];

    // 3) Total number of customers (status != 0)
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_customers 
        FROM smilo_customer 
        WHERE status != 0
    ");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalCustomers = (int)$row['total_customers'];

    // 4) Messages created since start of current month
    $firstDayOfMonth = date('Y-m-01 00:00:00');
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS messages_this_month 
        FROM smilo_contact_msg 
        WHERE created >= :firstDay
    ");
    $stmt->bindValue(':firstDay', $firstDayOfMonth);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $messagesThisMonth = (int)$row['messages_this_month'];

    // 5) Output JSON
    header('Content-Type: application/json');
    echo json_encode([
        'total_messages'       => $totalMessages,
        'total_customers'      => $totalCustomers,
        'messages_this_month'  => $messagesThisMonth
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Failed to fetch report',
        'details' => $e->getMessage()
    ]);
}
?>
