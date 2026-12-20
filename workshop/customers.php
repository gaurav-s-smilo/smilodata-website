<?php include_once('core/connect_core.php'); 
$page_title = "Customers";
$id = "Customers";
?>
<!DOCTYPE html>
<html lang="en" ng-app="contactApp">
<head>
<?php include_once('part/ws_head.php'); ?>
<style>
  .alphabet-filter .btn[disabled] {
    background-color: #f0f0f0 !important;
    color: #999 !important;
    border-color: #ddd !important;
    cursor: not-allowed !important;
  }
</style>
</head>
<body>
  <!-- Topbar -->
<?php include_once('part/ws_nav.php'); ?>

  <!-- Main content -->
  <div class="main-content" id="mainContent" ng-controller="ContactController">
    <div class="mt-2 table-box p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h6 class="fw-bold">All Customer List</h6>
          <p class="text-muted"> Total Customers: {{ totalContacts }}</p>
        </div>
        <div class="search-box w-25">
          <div class="input-group">
            <input type="text" class="form-control search-input" placeholder="Search name/email/phone" ng-model="searchText">
            <button class="btn btn-light border search-btn" type="button">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Alphabet Filter -->
      <div class="alphabet-filter mb-4 d-flex flex-wrap gap-2">
        <button type="button"
                class="btn btn-sm" style="width:32px"
                ng-class="{'btn-outline-secondary': selectedLetter !== '', 'btn-secondary': selectedLetter === ''}"
                ng-click="filterByLetter('')">
          All
        </button>
        <button type="button"
                class="btn btn-sm" style="width:32px"
                ng-class="{'btn-outline-primary': selectedLetter !== letter, 'btn-primary': selectedLetter === letter}"
                ng-disabled="!alphabetMap[letter]"
                ng-repeat="letter in alphabet"
                ng-click="filterByLetter(letter)">
          {{ letter }}
        </button>
      </div>

      <div class="row g-3">
        <!-- Contact Card -->
        <div class="col-md-6 col-lg-4" ng-repeat="contact in (contacts | filter:searchText | filter:letterFilter) | limitTo:limit as filteredContacts">
          <div class="contact-card d-flex align-items-center p-3 shadow-sm rounded bg-white">
            <div class="initial-box me-3 bg-soft-blue text-white fw-bold d-flex justify-content-center align-items-center">
              {{ contact.name.charAt(0).toUpperCase() }}
            </div>
            <div>
              <div class="fw-semibold text-dark">{{ contact.name }}</div>
              <div class="small text-muted">{{ contact.email }}</div>
              <div class="small text-muted">{{ contact.phone }}</div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3" ng-if="filteredContacts.length == 0 && !loading">
          <em>No contact found.</em>
        </div>
      </div>
    </div>
  </div>

  <!-- AngularJS -->
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <script>
    const app = angular.module('contactApp', []);

    app.controller('ContactController', function($scope, $http) {
      $scope.contacts = [];
      $scope.totalContacts = 0;
      $scope.limit = 25;
      $scope.searchText = '';
      $scope.loading = false;

      $scope.alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
      $scope.selectedLetter = '';
      $scope.alphabetMap = {};

      $scope.loadContacts = function(offset = 0, limit = 25) {
        $scope.loading = true;
        $http.get(`<?php echo WS_URL; ?>api/fetch_contact.php?offset=${offset}&limit=${limit}`)
          .then(function(response) {
            $scope.totalContacts = response.data.total;
            $scope.contacts = $scope.contacts.concat(response.data.data);
            $scope.loading = false;
            $scope.updateAlphabetMap();
          }, function(error) {
            console.error("Failed to fetch contacts", error);
            $scope.loading = false;
          });
      };

      $scope.updateAlphabetMap = function() {
        $scope.alphabetMap = {};
        $scope.contacts.forEach(function(contact) {
          const first = contact.name.charAt(0).toUpperCase();
          if (/[A-Z]/.test(first)) {
            $scope.alphabetMap[first] = true;
          }
        });
      };

      $scope.filterByLetter = function(letter) {
        $scope.selectedLetter = letter;
      };

      $scope.letterFilter = function(contact) {
        if (!$scope.selectedLetter) return true;
        return contact.name.toUpperCase().startsWith($scope.selectedLetter);
      };

      $scope.loadMore = function() {
        if (!$scope.loading) {
          if ($scope.limit < $scope.contacts.length) {
            $scope.limit += 10;
          } else {
            $scope.loadContacts($scope.contacts.length, 10);
          }
        }
      };

      $scope.loadContacts();

      window.onscroll = function() {
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
          $scope.$apply($scope.loadMore);
        }
      };
    });
  </script>

  <!-- Bootstrap + Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo WS_ASSETS .'/ws_scripts.js'; ?>"></script>
</body>
</html>
