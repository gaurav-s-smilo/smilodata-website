
<footer class="py-5 px-3">
  <div class="container">
    <!-- Top Section -->
    <div class="row mb-4 align-items-start ">
      <div class="col-lg-6 text-center text-md-start">
        <img src="<?= ASSET_URL;?>img/smilodata_logo.svg" alt="Logo" class="footer-logo mb-3" />
        <div class="social-icons d-flex mb-3 text-md-left text-center align-items-center justify-content-center justify-content-md-start">
          <a href="https://www.linkedin.com/company/smilodataconsulting/" target="_blank"><i class="bi bi-linkedin"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61576927281939" target="_blank"><i class="bi bi-facebook"></i></a>
        </div>
        <div>
          <div><i class="bi bi-geo-alt-fill me-2"></i><strong>Hosur, India</strong><br><span>[Insert Full Hosur Office Address]</span></div>
          <div><i class="bi bi-geo-alt-fill me-2"></i><strong>United Kingdom</strong><br><span>[Insert Full UK Office Address]</span></div>
        </div>
      </div>

      <!-- Desktop Columns -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-between">
        <div>
          <h5 class="text-white mb-3">Company</h5>
          <ul class="list-unstyled">
            <li><a href="<?= SITE_URL;?>about-us/">About Us</a></li>
            <li><a href="<?= SITE_URL;?>services/">Our Services</a></li>
            <li><a href="<?= SITE_URL;?>industries/">Our Industries</a></li>
            <li><a href="<?= SITE_URL;?>about-us/#team">Team</a></li>
            <li><a href="<?= SITE_URL;?>contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-white mb-3">Services</h5>
          <ul class="list-unstyled">
            
            <li><a href="<?= SITE_URL;?>services+data+engineering/">Generative and Agentic A.I.</a></li>
            <li><a href="<?= SITE_URL;?>services+data+engineering/">Data Engineering</a></li>
            <li><a href="<?= SITE_URL;?>services+data+management/">Data Services</a></li>
            <li><a href="<?= SITE_URL;?>services+data+analytics/">Data Analytics</a></li>
            <li><a href="<?= SITE_URL;?>services+machine+learning/">Machine Learning</a></li>
             
           
          </ul>
        </div>
        <!-- <div>
          <h5 class="text-white mb-3">Industries</h5>
          <ul class="list-unstyled">
            <li><a href="<?= SITE_URL;?>about-us/">About Us</a></li>
            <li><a href="<?= SITE_URL;?>industry+healthcare/">Healthcare</a></li>
            <li><a href="<?= SITE_URL;?>industry+automobile/">automobile</a></li>
            <li><a href="<?= SITE_URL;?>industry+tourism/">Tourism</a></li>
            <li><a href="<?= SITE_URL;?>industry+real+estate/">Real Estate</a></li>
            <li><a href="<?= SITE_URL;?>industry+education/">education</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-white mb-3">Blogs</h5>
          <ul class="list-unstyled">
            <li><a href="#">Articles</a></li>
            <li><a href="#">Categories</a></li>
            <li><a href="#">Vlogs</a></li>
            <li><a href="#">Tutorials</a></li>
            <li><a href="#">Partners</a></li>
            <li><a href="#">Contact Us</a></li>
          </ul> -->
        </div>
      </div>

      <!-- Mobile Accordion -->
      <div class="accordion d-lg-none mt-4" id="footerAccordion">
        <div class="accordion-item bg-transparent">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#companyCollapse">
              Company
            </button>
          </h2>
          <div id="companyCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">
              <ul class="list-unstyled">
			  		<li><a href="<?= SITE_URL;?>about-us/">About Us</a></li>
					<li><a href="<?= SITE_URL;?>services/">Our Services</a></li>
					<li><a href="<?= SITE_URL;?>industries/">Our Industries</a></li>
					<li><a href="#">Partners</a></li>
					<li><a href="#">Team</a></li>
					<li><a href="#">Blog</a></li>
					<li><a href="<?= SITE_URL;?>contact-us/">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item bg-transparent">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#servicesCollapse">
              Services
            </button>
          </h2>
          <div id="servicesCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">
              <ul class="list-unstyled">
				<li><a href="<?= SITE_URL;?>services+data+engineering/">Data Engineering</a></li>
				<li><a href="<?= SITE_URL;?>services+data+management/">Data Services</a></li>
				<li><a href="<?= SITE_URL;?>services+data+analytics/">Data Analytics</a></li>
				<li><a href="<?= SITE_URL;?>services+machine+learning/">Machine Learning</a></li>
				<li><a href="#">Partners</a></li>
				<li><a href="<?= SITE_URL;?>contact-us/">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item bg-transparent">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#industriesCollapse">
              Industries
            </button>
          </h2>
          <div id="industriesCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">
              <ul class="list-unstyled">
					<li><a href="<?= SITE_URL;?>about-us/">About Us</a></li>
					<li><a href="<?= SITE_URL;?>industry+healthcare/">Healthcare</a></li>
					<li><a href="<?= SITE_URL;?>industry+automobile/">automobile</a></li>
					<li><a href="<?= SITE_URL;?>industry+tourism/">Tourism</a></li>
					<li><a href="<?= SITE_URL;?>industry+real+estate/">Real Estate</a></li>
					<li><a href="<?= SITE_URL;?>industry+education/">education</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item bg-transparent">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#blogsCollapse">
              Blogs
            </button>
          </h2>
          <div id="blogsCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">
              <ul class="list-unstyled">
					<li><a href="#">Articles</a></li>
					<li><a href="#">Categories</a></li>
					<li><a href="#">Vlogs</a></li>
					<li><a href="#">Tutorials</a></li>
					<li><a href="#">Partners</a></li>
					<li><a href="#">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="footer-bottom text-center mt-4 d-flex flex-md-row flex-column gap-3 align-items-center justify-content-center" style="font-weight:200;">
      	<p>© 2015 - 2025 SmiloData.com</p>
        <p><a href="<?= SITE_URL;?>terms-of-service/" class="text-white text-decoration-none me-3">Terms of Service</a></p>
        <p><a href="<?= SITE_URL;?>privacy-policy/" class="text-white text-decoration-none">Privacy Policy</a></p>
        <p><a href="<?= SITE_URL;?>site-map/" class="text-white text-decoration-none">Site Map</a></p>

    </div>
  </div>
</footer>