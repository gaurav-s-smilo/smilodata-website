<?php
// read_message.php

include_once('core/connect_core.php'); 
validateUserSession();
$page_title = "Dashboard";
$id = "Dashboard";

// 1) Read and validate the “user_id” parameter
if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    header('Location: messages.php');
    exit;
}
$customerId = (int) $_GET['user_id'];

try {
    // 2) Fetch customer (user) details
    $stmt = $conn->prepare("
        SELECT id, name, email, phone, created 
        FROM smilo_customer 
        WHERE id = ? 
        LIMIT 1
    ");
    $stmt->execute([$customerId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        header('Location: messages.php');
        exit;
    }

    // 3) Fetch all messages for this customer/user
    $stmt = $conn->prepare("
        SELECT id AS msg_id, intent, message, created 
        FROM smilo_contact_msg 
        WHERE cst_id = ? AND status != 0 
        ORDER BY created DESC
    ");
    $stmt->execute([$customerId]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    header('Location: messages.php');
    exit;
}

// 4) Helper function to generate initials from a name string
function getInitials($name) {
    $words = preg_split('/\s+/', trim($name));
    $initials = '';
    foreach ($words as $w) {
        if (strlen($w) > 0) {
            $initials .= strtoupper($w[0]);
        }
    }
    return substr($initials, 0, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Include your head partial: CSS, meta tags, etc. -->
  <?php include_once('part/ws_head.php'); ?>

  <style>
    /* Profile circle styling for initials */
    .profile-circle {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background-color: #6f42c1; /* Purple color */
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      font-weight: bold;
      margin: 0 auto 10px auto;
    }

    /* Card styling for customer details */
    .customer-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }

    /* Card styling for each message block */
    .message-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }

    /* “Go Back” link styling */
    .go-back {
      font-size: 1rem;
      font-weight: 500;
      margin-bottom: 20px;
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      color: #2D087A;
    }
    .go-back i {
      font-size: 1.2rem;
      margin-right: 6px;
    }
  </style>
</head>

<body>
  <!-- Topbar / Sidebar Navigation -->
  <?php include_once('part/ws_nav.php'); ?>

  <!-- Main container (ensures proper sidebar collapsing) -->
  <div class="main-content" id="mainContent">
    <div class="container-fluid py-4">
      <!-- 1) “Go Back” Link -->
      <a href="messages.php" class="go-back">
        <i class="bi bi-arrow-left"></i>
        Go Back
      </a>

      <div class="row mt-3">
        <!-- 2a) Left Column: Customer Details -->
        <div class="col-lg-4">
          <div class="customer-card text-center">
            <!-- Profile Circle with Initials -->
            <div class="profile-circle">
              <?= htmlspecialchars(getInitials($customer['name'])); ?>
            </div>
            <!-- Name, Email, Phone -->
            <h4 class="mb-1"><?= htmlspecialchars(strtoupper($customer['name'])); ?></h4>
            <p class="mb-1"><?= htmlspecialchars($customer['email']); ?></p>
            <p class="mb-3"><?= htmlspecialchars($customer['phone']); ?></p>
            <hr>
            <?php
              $createdDate = date_create($customer['created']);
              $formattedCreated = date_format($createdDate, 'j F, Y');
            ?>
            <p class="text-muted">Added on: <?= $formattedCreated; ?></p>
          </div>
        </div>

        <!-- 2b) Right Column: Messages List -->
        <div class="col-lg-8">
          <?php if (count($messages) === 0): ?>
            <p class="text-muted">No messages found for this user.</p>
          <?php else: ?>
            <?php foreach ($messages as $msg): ?>
              <?php
                $msgDate = date_create($msg['created']);
                $formattedMsgDate = date_format($msgDate, 'j F, Y \a\t h:i A');
              ?>
              <div class="message-card">
                <!-- Intent & Date/Time -->
                <p>
                  <strong>Intent:</strong> <?= htmlspecialchars($msg['intent']); ?><br>
                  <small class="text-muted">Date: <?= $formattedMsgDate; ?></small>
                </p>
                <hr>
                <!-- Message Content -->
                <p><?= nl2br(htmlspecialchars($msg['message'])); ?></p>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Common JS (site scripts, Bootstrap JS, etc.) -->
  <script src="<?= WS_ASSETS ?>/ws_scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
