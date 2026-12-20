 <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <i class="bi bi-list toggle-btn" id="sidebarToggle" onclick="toggleSidebar()" style="cursor: pointer;"></i>
      <h5 class="mb-0 fw-bold">SmiloBoard</h5>
      <span class="text-muted" ><?php echo $page_title; ?></span>
    </div>
    <div class="dropdown admin-dropdown">
      <button class="btn btn-light rounded-pill px-2 py-2 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
        <i class="bi bi-person-circle"></i>
        <span>Admin</span>
        <i class="bi bi-chevron-down small"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <!-- <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> My Profile</a></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-shield-lock"></i> Account</a></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-person-add"></i>Users</a></li> 
        <li><hr class="dropdown-divider"></li> -->
        <li><a class="dropdown-item text-danger" href="<?php echo WS_URL.'logout.php'; ?>" ><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <nav class="nav flex-column">
      <a class="nav-link <?php echo nav_active("Dashboard" , $id);?>" href="<?php echo WS_URL;?> "><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a class="nav-link <?php echo nav_active("Message" , $id);?>" href="<?php echo WS_URL.'messages.php';?>"><i class="bi bi-envelope"></i><span>Messages</span></a>
      <a class="nav-link <?php echo nav_active("Customers" , $id);?>" href="<?php echo WS_URL.'customers.php';?>"><i class="bi bi-people"></i><span>Customers</span></a>
      <a class="nav-link <?php echo nav_active("test" , $id);?>" href="<?php echo WS_URL.'test_form.php';?>"><i class="bi bi-bezier2"></i><span>test form</span></a>
    </nav>
    
  </div>

</div>