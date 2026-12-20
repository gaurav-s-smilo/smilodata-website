<header id="header" class="header d-flex align-items-center fixed-top">
    <!-- <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between"> -->
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-end">

      <a href="<?= SITE_URL;?>" class="logo d-flex align-items-center me-auto me-xl-0">
      <img src="<?= ASSET_URL.'img/smilodata_logo.svg';?>" alt="SmiloData" /> 
    </a>

      <nav id="navmenu" class="navmenu">
        
        <ul>
          <li><a href="<?= SITE_URL;?>" <?php if($nav_title=='home'){echo 'class="active"';}?>>Home</a></li>
          <li><a href="<?= SITE_URL;?>about-us/" <?php if($nav_title=='about-us'){echo 'class="active"';}?>>About Us</a></li>
          <li><a href="<?= SITE_URL;?>services/" <?php if($nav_title=='services'){echo 'class="active"';}?>>Our Services</a></li>
          <li><a href="<?= SITE_URL;?>industries/" <?php if($nav_title=='industries'){echo 'class="active"';}?>>Industries</a></li>
          <!-- <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li> -->
          <!-- <li><a href="#">Blog</a></li> -->
        
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list text-white"></i>
      </nav>
 <a class="btn-getstarted" href="<?= SITE_URL;?>contact-us/">Contact Us</a> 
      
 
    </div>
  </header>