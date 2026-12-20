 <!-- ================================
         1) Report Block (Styled as requested)
         ================================ -->
    <div ng-controller="ReportController">

      <!-- Header with Report title, date selector, and date range -->
      <div class="d-flex align-items-center gap-2 mb-2">
        <span class="fw-bold me-2">Report</span>
        
      </div>

      <!-- Three Cards, each in a column -->
      <div class="row g-3">
        <!-- Card 1: Total Messages -->
        <div class="col-md-4">
          <div class="card-box">
            <h5 class="text-primary" style="font-size:32px;">{{ report.total_messages }}</h5>
            <p>
              Total Messages<br>
              
            </p>
          </div>
        </div>

        <!-- Card 2: Total Customers -->
        <div class="col-md-4">
          <div class="card-box">
            <h5 class="text-danger" style="font-size:32px;">{{ report.total_customers }}</h5>
            <p>
              Total Customers<br>
              <small><!-- optional subtext --></small>
            </p>
          </div>
        </div>

        <!-- Card 3: Messages This Month -->
        <div class="col-md-4">
          <div class="card-box">
            <h5 class="text-info" style="font-size:32px;">{{ report.messages_this_month }}</h5>
            <p>
              Messages This Month<br>
              <small><!-- optional subtext --></small>
            </p>
          </div>
        </div>
      </div>

    </div>
    <!-- /Report Block -->