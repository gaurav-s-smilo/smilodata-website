<div class="mt-2 table-box p-3" >
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h6 class="fw-bold">All Customer List</h6>
        <p class="text-muted"> Total Customers: 100</p> </div> 
        <div class="search-box w-25">
        <div class="input-group">
            <input type="text" class="form-control search-input" placeholder="Search name/email/phone" ng-model="searchText">
            <button class="btn btn-light border search-btn" type="button">
                <i class="bi bi-search"></i>
            </button>
            </div>
        </div>
      </div>

      <div class="row g-3">
      <!-- Contact Card -->
       
        <div class="col-md-6 col-lg-4"  ng-repeat="contact in contacts.slice(0, limit) | filter:searchText as filteredContacts track by contact.id">
            <div class="contact-card d-flex align-items-center p-3 shadow-sm rounded bg-white">
            <div class="initial-box me-3 bg-soft-blue text-white fw-bold d-flex justify-content-center align-items-center">{{ contact.name }}</div>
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
      <!-- Repeat .col with different initials/colors for each contact -->
    </div>
</div>