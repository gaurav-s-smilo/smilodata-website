 <div class="mt-2 table-box p-3" ng-controller="MessageController">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold">Recent Messages</h6>
        <a href="<?= WS_URL; ?>messages.php" class="small text-decoration-none">View All</a>
      </div>

      <!-- Debug: Print raw JSON from Angular scope (remove once working) -->
     
      <p><strong>Total messages:</strong> {{ messages.length }}</p>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Date &amp; Time</th>
              <th>Intent</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
  <tr ng-repeat="msg in messages track by $index">
    <td>
      <i class="bi bi-star" ng-class="{'text-warning': msg.fav === 1}"></i>
    </td>
    <td>
      <!-- Link both email and name to read_message.php?user_id=<cst_id> -->
      <a href="read_message.php?user_id={{ msg.cst_id }}" class="text-decoration-none" title="Read Message">
        {{ msg.email }}
      </a><br>
      <small class="text-muted">
        <a href="read_message.php?user_id={{ msg.cst_id }}" class="text-muted text-decoration-none" title="Read Message">
          {{ msg.name }}
        </a>
      </small>
    </td>
    <td>{{ msg.phone }}</td>
    <td>{{ formatDate(msg.date) }}</td>
    <td><span class="text-primary">● {{ msg.intent }}</span></td>
    <td>
      <i class="bi bi-telephone-fill text-success" ng-if="msg.status === 1"></i>
      <i class="bi bi-telephone-x text-danger" ng-if="msg.status === 0"></i>
    </td>
  </tr>
  <tr ng-if="messages.length === 0">
    <td colspan="6" class="text-center text-muted">No messages found.</td>
  </tr>
</tbody>
        </table>
      </div>
    </div>