<?php include_once('core/connect_core.php'); 
$page_title = "Message";
$id = "Message";
?>
<!DOCTYPE html>
<html lang="en" ng-app="msgApp">
<head>
<?php Include_once('part/ws_head.php'); ?>
<style>
  .filter-box {
    background-color: #ffffff;
    border-radius: 16px;
    padding: 1rem;
    margin-bottom: 1rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
  }
  .star-toggle {
    cursor: pointer;
    transition: transform 0.3s ease;
  }
  .star-toggle.clicked {
    transform: scale(1.2);
  }
  .highlighted-row {
    animation: highlightRow 1.2s ease-in-out;
  }
  @keyframes highlightRow {
    0% { background-color: #fffacc; }
    100% { background-color: transparent; }
  }
  .toast {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    background-color: #0d6efd;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    display: none;
  }
  .toast.show {
    display: block;
    animation: fadeInOut 3s forwards;
  }
  @keyframes fadeInOut {
    0% { opacity: 0; transform: translateY(-10px); }
    10% { opacity: 1; transform: translateY(0); }
    90% { opacity: 1; }
    100% { opacity: 0; transform: translateY(-10px); }
  }
</style>
</head>
<body ng-controller="MessageController">
<?php include_once('part/ws_nav.php'); ?>

<div class="main-content" id="mainContent">
  <div class="filter-box">
    <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-2">
        <div class="input-group input-group-sm" style="width: 280px;">
          <input type="text" class="form-control bg-light-subtle" placeholder="Search by Email or Contact" ng-model="searchText">
          <button class="btn btn-outline-secondary" type="button">
            <i class="bi bi-search"></i>
          </button>
        </div>
        <span class="text-muted small ms-2">Total: {{ messages.length }}</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <label class="form-label m-0">Sort</label>
        <button class="btn btn-outline-warning btn-sm" ng-click="filterStarredOnly = !filterStarredOnly">
          <i class="bi" ng-class="{'bi-star-fill': filterStarredOnly, 'bi-star': !filterStarredOnly}"></i>
          {{ filterStarredOnly ? 'Show All' : 'Only Starred' }}
        </button>

        <label class="form-label m-0">Sort By</label>
        <select class="form-select form-select-sm" style="width: auto;" ng-model="sortBy">
          <option value="date">Date</option>
          <option value="intent">Intent</option>
          <option value="status">Status</option>
        </select>
        <select class="form-select form-select-sm" style="width: auto;" ng-model="sortOrder">
          <option value="desc">Descending</option>
          <option value="asc">Ascending</option>
        </select>

        <select class="form-select form-select-sm" style="width: auto;" id="bulkAction" ng-disabled="selectedIds.length === 0" ng-change="applyBulkAction()" ng-model="bulkAction">
          <option value="">Action</option>
          <option value="favorite">Mark Favorite</option>
          <option value="delete">Delete</option>
        </select>
      </div>
    </div>
  </div>

  <div class="table-box bg-white p-4 rounded shadow-sm">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th><input type="checkbox" ng-click="toggleAllSelection()"></th>
            <th>#</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Date & Time</th>
            <th>Intent</th>
            <th>Status</th>
           
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="msg in messages | filter:searchText | filter:starredFilter | filter:statusFilter | orderBy:sortBy:sortOrder === 'desc'" ng-class="{'highlighted-row': msg.justStarred}">
            <td><input type="checkbox" ng-model="msg.selected" ng-change="updateSelection(msg)"></td>
            <td>
              <i class="bi star-toggle"
                 ng-class="{'bi-star-fill text-warning clicked': msg.fav == 1, 'bi-star': msg.fav != 1}"
                 ng-click="toggleFavorite(msg)"></i>
            </td>
            <td>{{ msg.email }}<br><small class="text-muted">{{ msg.name }}</small></td>
            <td>{{ msg.phone }}</td>
            <td>{{ msg.date | date:'dd MMM yyyy : HH:mm a' }}</td>
            <td><span class="text-primary">● {{ msg.intent }}</span></td>
            <td><i class="bi bi-telephone-fill text-success"></i></td>
            
          </tr>
        </tbody>
      </table>
      <div class="text-center text-muted" ng-if="loading">Loading more messages...</div>
    </div>
  </div>
</div>

<div class="toast" id="toast">Favorite updated!</div>

<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
<script>
  const app = angular.module('msgApp', []);

  app.config(function($httpProvider) {
    $httpProvider.defaults.headers.post['Content-Type'] = 'application/json';
  });

  app.controller('MessageController', function($scope, $http, $timeout) {
    $scope.messages = [];
    $scope.offset = 0;
    $scope.limit = 15;
    $scope.loading = false;
    $scope.selectedIds = [];
    $scope.bulkAction = "";
    $scope.sortBy = 'date';
    $scope.sortOrder = 'desc';
    $scope.filterStarredOnly = false;

    $scope.starredFilter = function(msg) {
      return (!$scope.filterStarredOnly || msg.fav == 1);
    };

    $scope.statusFilter = function(msg) {
      return msg.status !== 0;
    };

    $scope.loadMessages = function() {
      if ($scope.loading) return;
      $scope.loading = true;
      $http.get(`api/fetch_messages.php?offset=${$scope.offset}&limit=${$scope.limit}`).then(function(response) {
        response.data.forEach(msg => {
          msg.selected = false;
          msg.fav = +msg.fav;
          msg.status = +msg.status;
          msg.justStarred = false;
        });
        $scope.messages = $scope.messages.concat(response.data);
        $scope.offset += $scope.limit;
        $scope.loading = false;
      });
    };

    $scope.toggleFavorite = function(msg) {
      const newFav = msg.fav === 1 ? 0 : 1;
      $http.post('api/update_fav.php', { msg_id: msg.msg_id, fav: newFav }).then(function(response) {
        if (response.data.status === 'success') {
          msg.fav = newFav;
          if (newFav === 1) {
            msg.justStarred = true;
            $timeout(() => msg.justStarred = false, 1500);
          }
          showToast("Favorite updated!");
        } else {
          
          showToast("Error updating favorite");
        }
      }, function() {
        showToast("Server error while updating");
      });
    };

    $scope.updateSelection = function(msg) {
      msg.selected ? $scope.selectedIds.push(msg.msg_id) : $scope.selectedIds = $scope.selectedIds.filter(id => id !== msg.msg_id);
    };

    $scope.toggleAllSelection = function() {
      const allSelected = $scope.messages.every(msg => msg.selected);
      $scope.messages.forEach(msg => msg.selected = !allSelected);
      $scope.selectedIds = $scope.messages.filter(m => m.selected).map(m => m.msg_id);
    };

    $scope.applyBulkAction = function () {
  if ($scope.bulkAction === 'favorite') {
    $scope.messages.forEach(msg => {
      if ($scope.selectedIds.includes(msg.msg_id)) {
        msg.fav = 1;
        $http.post('api/update_fav.php', { msg_id: msg.msg_id, fav: 1 });
      }
    });
    showToast("Selected marked as favorite");
  } else if ($scope.bulkAction === 'delete') {
    $http.post('api/delete_messages.php', { ids: $scope.selectedIds }).then(function (response) {
      if (response.data.status === 'success') {
        // Store message in localStorage and reload
        localStorage.setItem('toastMsg', 'Selected messages moved to trash');
        location.reload();
      } else {
        showToast("Error deleting messages");
      }
    }, function () {
      showToast("Server error while deleting");
    });
  }

  $scope.selectedIds = [];
  $scope.bulkAction = "";
};


    function showToast(message) {
      const toast = document.getElementById("toast");
      toast.textContent = message;
      toast.classList.add("show");
      setTimeout(() => {
        toast.classList.remove("show");
      }, 3000);
    }

    window.onscroll = function() {
      if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
        $scope.$apply($scope.loadMessages);
      }
    };

    $timeout(() => {
  const msg = localStorage.getItem('toastMsg');
  if (msg) {
    showToast(msg);
    localStorage.removeItem('toastMsg');
  }
}, 100);

    $scope.loadMessages();
  });
</script>
<script src="<?php echo WS_ASSETS .'/ws_scripts.js'; ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
