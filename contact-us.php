<?php
require_once(__DIR__ .'/core/main-core.php'); 

$page_name = 'SmiloData.com - Contact Us';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);

$pageUrl = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$serviceType = 'Contact';
$nav_title = "Contact Us";
$module = 'Contact form';
?>
<!DOCTYPE html>
<html lang="en" ng-app="contactApp">
<head>
  <?php require_once(__DIR__ . '/plugins/head.php'); ?>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <style>
    .text-success, .text-danger { color: #fff; }
    .form-card h3 { font-weight: 600; }
    .form-card img { display: inline-block; margin-bottom: 10px; max-width: 120px; }
    .form-heading { color: #fff; margin-bottom: 20px; }
  </style>
</head>

<body class="index-page" ng-controller="ContactController">

<?php require_once(__DIR__ . '/plugins/header.php'); ?>

<script>
  window.contactPageData = {
    pageUrl: "<?= $pageUrl ?>",
    module: "<?= $module ?>",
    page: "<?= $page_name ?>",
    intent: "<?= $nav_title ?>",
    serviceType: "<?= $serviceType ?>"
  };
</script>

<main class="main">
  <section class="contact-section">
    <div class="container d-flex text-left justify-content-center">
      <div class="w-md-85">
        <div class="row g-0 align-items-stretch">
          
          <!-- Contact Info -->
          <div class="col-lg-4 position-relative">
            <div class="image-box h-100">
              <img src="<?= ASSET_URL; ?>img/contact.png" alt="Team">
            </div>
            <div class="contact-box">
              <h2>Let’s Connect</h2>
              <p class="mt-3 mb-5">and discuss possible collaboration to shape a future together.</p>
              <div class="mt_5">
                <p class="infor"><i class="bi bi-telephone-fill me-2"></i>91-9361340497</p>
                <p class="infor"><i class="bi bi-envelope-fill me-2"></i>contact@smilodata.com</p>
              </div>
            </div>
          </div>

          <!-- Contact Form -->
          <div class="col-lg-8" style="min-height:580px;">
            <div class="form-card">
              <div ng-if="!formSubmitted">
                <h2 class="form-heading">Drop Your Message</h2>

                <form name="contactForm" ng-submit="sendMessage($event)" novalidate autocomplete="off">
                  <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" ng-model="formData.name" required>
                  </div>
                  <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Your Email Address" ng-model="formData.email" required>
                  </div>

                  <!-- Country Code and Phone -->
                  <div class="mb-3 d-flex align-items-center">
                    <div style="flex: 0 0 auto; width: auto;">
                      <select class="form-select" style="min-width: 90px;" ng-model="formData.countryCode" required>
                        <option value="+91" selected>+91 🇮🇳</option>
                        <option value="+1">+1 🇺🇸</option>
                        <option value="+44">+44 🇬🇧</option>
                        <option value="+61">+61 🇦🇺</option>
                        <option value="+971">+971 🇦🇪</option>
                      </select>
                    </div>
                    <div class="flex-grow-1 ms-2">
                      <input type="tel" name="phone" class="form-control" placeholder="Phone number" ng-model="formData.phone" required>
                    </div>
                  </div>

                  <div class="mb-3">
                    <select class="form-select" name="service" ng-model="formData.service" required>
                      <option value="" disabled selected hidden>Select a Reason to Connect</option>  
                      <option value="General">General Enquiry</option>
                      <option value="Consultation">Request Free Consultation</option>
                      <option value="Service Enquiry">Enquire about services</option>
                      <option value="collaborate">Collaborate or Partnership Request</option>
                      <option value="feedbacks">Feedback or Suggestions</option>
                      <option value="other">Other (Please Specify)</option>
                    </select>
                  </div>

                  <div class="mb-4">
                    <textarea name="message" class="form-control" placeholder="Message for us..." ng-model="formData.message" required></textarea>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-submit text-center">Submit</button>
                  </div>
                </form>
              </div>

              <!-- Message Section -->
              <div ng-if="formSubmitted" class="p-4 text-center bg-light rounded">
                <div ng-if="successMessage">
                  <img src="<?= ASSET_URL; ?>img/success.png" alt="Success" width="60" class="mb-3">
                  <h3 class="mb-2 text-success">Message Sent Successfully!</h3>
                  <p>{{ successMessage }}</p>
                </div>
                <div ng-if="errorMessage">
                  <img src="<?= ASSET_URL; ?>img/failed.png" alt="Error" width="60" class="mb-3">
                  <h3 class="mb-2 text-danger">Oops! Something went wrong.</h3>
                  <p>{{ errorMessage }}</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

   <!-- Address & Map Section -->
<section class="my-5">
  <div class="container pt-5">
    <div class="row">
      <div class="col-md-6 d-flex align-items-center">
        <div>
          <h2 class="mb-4" style="color: #2D087A;">Reach Out To Us</h2>
          <h5 style="color: #5628B4;">
            <i class="bi bi-geo-alt-fill me-2"></i>Hosur, India
          </h5>
          <p>Smilo Data Consulting Services PVT. LTD<br><strong>[Insert Full Hosur Office Address]</strong></p>
          <a href="#" target="_blank" rel="noopener noreferrer"><small>[Insert Hosur Google Maps Link]</small></a>
          <br><br>
          <h5 style="color: #5628B4;">
            <i class="bi bi-geo-alt-fill me-2"></i>United Kingdom
          </h5>
          <p>SmiloData<br><strong>[Insert Full UK Office Address]</strong></p>
          <a href="#" target="_blank" rel="noopener noreferrer"><small>[Insert UK Google Maps Link]</small></a>
        </div>
      </div>
      <div class="col-md-6">
        <div class="map-container d-flex align-items-center justify-content-center rounded-4" style="min-height:600px;background:#F2ECFF;border:1px dashed #7336F1;">
          <div class="text-center p-4">
            <i class="bi bi-map" style="font-size:48px;color:#7336F1;"></i>
            <h4 class="mt-3">Office Map Embed</h4>
            <p class="mb-0"><strong>[Insert Hosur and UK Google Maps Embed URLs]</strong></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Social Links Section -->
<section>
  <div class="container my-5 text-center" style="border-top: 1px solid #999; padding-top: 80px;">
    <h3 class="fw-bold mb-4" style="color:#2D087A;">Join us for Regular Updates</h3>
    <div class="social_icons">
      <a href="https://www.facebook.com/profile.php?id=61576927281939" target="_blank" class="mx-2" style="color:#4267B2;font-size:2rem;">
        <i class="bi bi-facebook"></i>
      </a>
      <a href="#" class="mx-2" style="color:#1DA1F2;font-size:2rem;">
        <i class="bi bi-twitter"></i>
      </a>
      <a href="#" class="mx-2" style="color:#E1306C;font-size:2rem;">
        <i class="bi bi-instagram"></i>
      </a>
      <a href="#" class="mx-2" style="color:#FF0000;font-size:2rem;">
        <i class="bi bi-youtube"></i>
      </a>
      <a href="https://www.linkedin.com/company/smilodataconsulting/about/?viewAsMember=true" target="_blank" class="mx-2" style="color:#0077B5;font-size:2rem;">
        <i class="bi bi-linkedin"></i>
      </a>
    </div>
  </div>
</section>

</main>

<?php 
  require_once(__DIR__ . '/plugins/footer.php');
  require_once(__DIR__ . '/plugins/script.php');
?>

<!-- AngularJS Controller -->
<script>
  var app = angular.module('contactApp', []);
  app.controller('ContactController', function ($scope, $http, $timeout) {
    $scope.formData = {
      name: '',
      email: '',
      phone: '',
      countryCode: '+91',
      service: '',
      message: '',
      pageUrl: window.contactPageData.pageUrl,
      module: window.contactPageData.module,
      page: window.contactPageData.page,
      intent: window.contactPageData.intent,
      serviceType: window.contactPageData.serviceType
    };

    $scope.successMessage = '';
    $scope.errorMessage = '';
    $scope.formSubmitted = false;

    $scope.sendMessage = function ($event) {
      if ($event) $event.preventDefault();

      const fullPhone = $scope.formData.countryCode + ' ' + $scope.formData.phone;

      const payload = {
        ...$scope.formData,
        contact: fullPhone,
        timestamp: new Date().toISOString()
      };

      $http.post('/send-contact.php', payload).then(
        function (res) {
          $scope.successMessage = res.data.success || "Thanks! We’ll connect with you soon.";
          $scope.errorMessage = '';
          $scope.formSubmitted = true;
        },
        function (err) {
          $scope.errorMessage = err.data?.error || "Something went wrong. Please try again.";
          $scope.successMessage = '';
          $scope.formSubmitted = true;
          console.error(err);
        }
      );
    };
  });
</script>

</body>
</html>
