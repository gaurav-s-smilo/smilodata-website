<?php 
include_once('core/connect_core.php'); 
validateUserSession();
$page_title = "Dashboard";
$id = "Dashboard";
?>
<!DOCTYPE html>
<html lang="en" ng-app="contactApp">
<head>
  <!-- Include your standard head partial (metas, CSS links, etc.) -->
  <?php include_once('part/ws_head.php'); ?>

  <!-- AngularJS Library (must come before any Angular code) -->
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>

<body>
  <!-- Topbar / Navigation -->
  <?php include_once('part/ws_nav.php'); ?>

  <!-- Main Content Area -->
  <div class="main-content" id="mainContent">

   <?php include_once('part/dash_report.php'); ?>
<?php include_once('part/dash_msg_block.php'); ?>

    <!-- ================================
         2) Recent Messages Table (as before)
         ================================ -->
   
    <!-- /Recent Messages Table -->

  </div>
  <!-- /.main-content -->


  <!-- ======================
       Common JS Includes
       ====================== -->
  <script src="<?= WS_ASSETS ?>/ws_scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ======================
       AngularJS Application Code
       ====================== -->
  <script>
    var app = angular.module('contactApp', []);

    // ---------------------------------------
    // 1) ReportController: Fetch summary data
    // ---------------------------------------
    app.controller('ReportController', function($scope, $http) {
      $scope.report = {
        total_messages: 0,
        total_customers: 0,
        messages_this_month: 0
      };

      // Call our new API to fetch the three values
      $http.get('<?= WS_URL; ?>api/fetch_report.php').then(
        function(res) {
          console.log("✅ Report API response:", res.data);
          $scope.report = res.data;
        },
        function(err) {
          console.error("❌ Failed to fetch report:", err);
        }
      );
    });

    // ---------------------------------------
    // 2) MessageController: Fetch recent messages
    // ---------------------------------------
    app.controller('MessageController', function($scope, $http) {
      $scope.messages = [];

      $http.get('<?= WS_URL; ?>api/get_messages.php?offset=0&limit=12').then(
        function(res) {
          console.log("✅ API response received:", res.data);
          $scope.messages = res.data;
        },
        function(err) {
          console.error("❌ Failed to fetch messages:", err);
        }
      );

      // Helper to format date strings
      $scope.formatDate = function(datetimeStr) {
        var date = new Date(datetimeStr);
        var options = { day: '2-digit', month: 'short', year: '2-digit', hour: '2-digit', minute: '2-digit' };
        return date.toLocaleString('en-IN', options);
      };
    });
  </script>
</body>
</html>
