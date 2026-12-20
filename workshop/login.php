<?php
include_once('core/connect_core.php'); 

if (isset($_SESSION['user'])) {
    header("Location:".WS_URL);
  }

  //print_r($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Workshop Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f2f0fb;
      font-family: "Segoe UI", sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
    }

    header {
      background-color: #fff;
      padding: 1rem 2rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .logo {
      font-weight: 700;
      font-size: 1.25rem;
      color: #212529;
    }

    .nav-link {
      font-size: 0.9rem;
      color: #90a4ae;
    }

    .main-content {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem 1rem;
      gap: 2rem;
      flex-wrap: wrap;
    }

    .card-left,
    .card-right {
      border-radius: 12px;
      overflow: hidden;
      background-color: #fff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    }

    .card-left {
      background: #111;
      color: #fff;
      min-height: 320px;
      max-width: 500px;
      width: 100%;
      padding: 2rem;
      background-image: url('img/workshop_wall.jpg'); /* Replace with your actual image */
      background-size: fill;
      background-position: center;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
    }

    .card-left p {
      font-size: 0.95rem;
    }

    .card-left h2 {
      font-weight: 700;
      font-size: 2rem;
    }

    .card-right {
      max-width: 400px;
      width: 100%;
      padding: 2rem;
      min-height: 320px;
    }

    .form-control {
      background-color: #ecf1f7;
    }

    .btn-primary {
      background-color: #5b2be0;
      border: none;
    }

    footer {
      background-color: #1d223b;
      color: #bbb;
      text-align: center;
      font-size: 0.85rem;
      padding: 1rem;
    }

    @media (max-width: 768px) {
      .main-content {
        flex-direction: column;
        padding: 1rem;
      }
      .card-left{
        Display:none!important;
      }
      .card-left,
      .card-right {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <header class="d-flex justify-content-between align-items-center">
    <div class="logo">SmiloWorkshop</div>
     
  </header>

  <!-- Main Content: Two Separate Boxes -->
  <section class="main-content" ng-app="loginApp" ng-controller="LoginController">
  <div class="card-left">
    <p>Login and monitor your Performance</p>
    <h2>WORKSHOP</h2>
  </div>

  <div class="card-right">
    <h6 class="fw-bold mb-4">Login With Your Credentials</h6>
    <form ng-submit="login()" novalidate>
      <div class="mb-3">
        <input type="email" class="form-control" ng-model="user.email" placeholder="Your Email" required />
      </div>
      <div class="mb-3">
        <input type="password" class="form-control" ng-model="user.password" placeholder="Password" required />
      </div>
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="keepLoggedIn" ng-model="user.keepLoggedIn" />
        <label class="form-check-label" for="keepLoggedIn">Keep me logged in</label>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
      <p class="text-danger mt-3" ng-show="error">{{ error }}</p>
    </form>
  </div>
</section>

  <!-- Footer -->
  <footer>
    All copyrights to Smilodata.com | 2025
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
<script>
  angular.module('loginApp', [])
    .controller('LoginController', function ($scope, $http) {
      $scope.user = {};

      $scope.login = function () {
        $http.post('login_check.php', $scope.user)
          .then(function (response) {
            if (response.data.success) {
              window.location.href = 'index.php';
            } else {
              $scope.error = response.data.message;
            }
          }, function (error) {
            $scope.error = "Server error occurred.";
          });
      };
    });
</script>
</body>
</html>
