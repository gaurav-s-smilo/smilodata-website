<?php 
include_once('core/connect_core.php'); 
$page_title = "test";
$id = "test";
$cc = country_code();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include_once('part/ws_head.php'); ?>
  <style>
    .form-control.ng-invalid.ng-touched,
    .form-select.ng-invalid.ng-touched {
      border-color: #dc3545; /* Bootstrap danger color */
    }

    .text-danger.validation-feedback {
      min-height: 20px;
      font-size: 0.875rem;
    }

    .btn[disabled] {
      background-color: #cccccc !important;
      opacity: 0.6;
      cursor: not-allowed;
    }
  </style>
</head>
<body ng-app="formApp" ng-controller="FormController">

  <!-- Topbar -->
  <?php include_once('part/ws_nav.php'); ?>

  <!-- Main content -->
  <div class="main-content" id="mainContent">
    <div class="d-flex justify-content-center">
      <div class="contact-form-box bg-white p-4 rounded shadow-sm" style="max-width: 500px; width: 100%;">
        <h5 class="text-center fw-semibold mb-4">Let's Connect</h5>

        <!-- Angular Form with Validation -->
        <form name="contactForm" ng-submit="submitForm(contactForm)" ng-if="!formSubmitted" novalidate>
          <div class="mb-3">
            <input type="text" name="name" class="form-control form-control-lg bg-light-subtle"
                   placeholder="Name" ng-model="formData.name" required>
            <div class="text-danger validation-feedback" ng-show="contactForm.name.$touched && contactForm.name.$invalid">
              Name is required.
            </div>
          </div>

          <div class="mb-3">
            <input type="email" name="email" class="form-control form-control-lg bg-light-subtle"
                   placeholder="Email" ng-model="formData.email" required>
            <div class="text-danger validation-feedback" ng-show="contactForm.email.$touched && contactForm.email.$invalid">
              Enter a valid email.
            </div>
          </div>

          <div class="mb-3">
            <div class="input-group input-group-lg">
              <select class="form-select bg-light-subtle" name="country_code" ng-model="formData.country_code" required>
                <option ng-repeat="country in countryCodes" value="{{country.code}}">{{country.code}}</option>
              </select>
              <input type="tel" name="phone" class="form-control bg-light-subtle"
                     placeholder="Phone Number" ng-model="formData.phone" required>
            </div>
            <div class="text-danger validation-feedback" ng-show="contactForm.phone.$touched && contactForm.phone.$invalid">
              Phone number is required.
            </div>
          </div>

          <div class="mb-3">
            <select class="form-select form-select-lg bg-light-subtle"
                    name="intent" ng-model="formData.intent" required>
              <option disabled selected value="">Select Subject</option>
              <option>Request Demo</option>
              <option>Service Enquiry</option>
              <option>Collaboration</option>
              <option>Consultation</option>
              <option>Raise a Concern </option>
              <option>Other</option>
            </select>
            <div class="text-danger validation-feedback" ng-show="contactForm.intent.$touched && contactForm.intent.$invalid">
              Please select a subject.
            </div>
          </div>

          <div class="mb-3">
            <textarea name="message" rows="4" class="form-control form-control-lg bg-light-subtle"
                      placeholder="Message" ng-model="formData.message" required></textarea>
            <div class="text-danger validation-feedback" ng-show="contactForm.message.$touched && contactForm.message.$invalid">
              Message is required.
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg"
                    style="background-color: #5a22c4;" ng-disabled="contactForm.$invalid">
              Submit
            </button>
          </div>
        </form>

        <!-- Success Message -->
        <div class="alert alert-success text-center" ng-if="formSubmitted">
          Your message has been successfully received. We will contact you soon.
        </div>
      </div>
    </div>
  </div>

  <!-- JS Files -->
  <script src="<?php echo WS_ASSETS . '/ws_scripts.js'; ?>"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <script>
    const app = angular.module('formApp', []);
    app.controller('FormController', function($scope, $http) {
      $scope.formData = {
        country_code: '+91'
      };
      $scope.countryCodes = <?php echo json_encode($cc); ?>;
      $scope.formSubmitted = false;

      $scope.submitForm = function(form) {
        if (form.$valid) {
          $http.post('<?php echo WS_URL; ?>api/submit_form.php', $scope.formData)
            .then(function(response) {
              if (response.data.success) {
                $scope.formSubmitted = true;
              } else {
                alert('Submission failed: ' + response.data.error);
              }
            }).catch(function(error) {
              console.error(error);
              alert('Server error. Please try again later.');
            });
        }
      };
    });
  </script>

  
</body>
</html>