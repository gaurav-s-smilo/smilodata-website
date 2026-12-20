<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Enhanced Dashboard | Workshop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f4f1fb;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
    }

    .sidebar {
      background-color: white;
      min-height: 100vh;
      padding: 1.5rem 1rem;
      width: 200px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.04);
    }

    .sidebar .nav-link {
      color: #333;
      font-weight: 500;
      border-radius: 10px;
      transition: background 0.3s, color 0.3s;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: #eee4ff;
      color: #7a43e5;
    }

    .topbar {
      background-color: white;
      padding: 0.5rem 1rem;
      height: 52px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .card-box {
      border-radius: 12px;
      padding: 1.5rem;
      background: white;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .table-box {
      border-radius: 16px;
      background-color: white;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.03);
    }

    .dropdown-menu-end {
      right: 0;
      left: auto;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: absolute;
        z-index: 1050;
        height: 100%;
        width: 200px;
        display: none;
      }

      .sidebar.show {
        display: block;
      }
    }
  </style>
</head>
<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
      <h5 class="fw-bold mb-4">Workshop</h5>
      <nav class="nav flex-column">
        <a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="#"><i class="bi bi-envelope me-2"></i> All Messages</a>
        <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> All Contacts</a>
      </nav>
      <div class="mt-auto pt-5">
        <h6 class="text-purple fw-semibold">Smilodata</h6>
      </div>
    </div>

    <!-- Main content -->
    <div class="flex-grow-1">
      <!-- Topbar -->
      <div class="topbar">
        <div class="d-flex align-items-center gap-2">
          <span class="fw-bold me-2">Report</span>
          <select class="form-select form-select-sm w-auto" id="reportSelect" onchange="updateDateRange()">
            <option>This week</option>
            <option>This month</option>
            <option>Last 3 months</option>
            <option>Last 6 months</option>
            <option>This year</option>
          </select>
          <span class="ms-2 text-muted" id="dateRange">1 March - 7 March’25</span>
        </div>
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle px-3 py-1 rounded-pill" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i> Admin
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">My Profile</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><a class="dropdown-item" href="#">Account</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
          </ul>
        </div>
      </div>

      <!-- Page content -->
      <div class="p-4">
        <div class="row g-3">
          <div class="col-md-4">
            <div class="card-box">
              <h5 class="text-primary">300</h5>
              <p>Total Message<br><small>240 Unique Contacts</small></p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box">
              <h5 class="text-danger">140</h5>
              <p>High Intent<br><small>160 Low Intent ( April )</small></p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box">
              <h5 class="text-info">72</h5>
              <p>Contacted<br><small>36 Listed False</small></p>
            </div>
          </div>
        </div>

        <div class="mt-5 table-box p-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold">Recent Messages</h6>
            <a href="#" class="small text-decoration-none">View All</a>
          </div>

          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Email</th>
                  <th>Contact</th>
                  <th>Date & Time</th>
                  <th>Intent</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><i class="bi bi-star"></i></td>
                  <td>Johndoe@gmail.com<br><small class="text-muted">john Doe</small></td>
                  <td>+91-9123456789</td>
                  <td>21 Mar 25 (10:00 PM)</td>
                  <td><span class="text-primary">● Demo req.</span></td>
                  <td><i class="bi bi-telephone-fill text-success"></i></td>
                  <td><i class="bi bi-pencil-square me-2"></i><i class="bi bi-eye me-2"></i><i class="bi bi-trash3"></i></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    const dateMap = {
      "This week": "2025-04-07 - 2025-04-09",
      "This month": "2025-04-01 - 2025-04-09",
      "Last 3 months": "2025-01-01 - 2025-04-09",
      "Last 6 months": "2024-10-03 - 2025-04-09",
      "This year": "2025-01-01 - 2025-04-09"
    };

    function updateDateRange() {
      const selected = document.getElementById("reportSelect").value;
      document.getElementById("dateRange").textContent = dateMap[selected];
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
