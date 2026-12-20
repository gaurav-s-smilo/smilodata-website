
<footer class="py-5 px-3">
  <div class="container">
    <!-- Top Section -->
    <div class="row mb-4 align-items-start ">
      <div class="col-lg-6 text-center text-md-start">
        <img src="<?= ASSET_URL;?>img/smilodata_logo.svg" alt="Logo" class="footer-logo mb-3" />
        <div class="social-icons d-flex mb-3 text-md-left text-center align-items-center justify-content-center justify-content-md-start">
          <a href="https://www.linkedin.com/company/smilodataconsulting/" target="_blank" ><i class="bi bi-linkedin"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61576927281939" target="_blank"><i class="bi bi-facebook" ></i></a>
        </div>
        <div class="footer-offices">
          <div class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i><strong>Hosur, India</strong><br><span>[Insert Full Hosur Office Address]</span></div>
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
            
            <li><a href="<?= SITE_URL;?>services/generative-and-agentic-ai/">Generative and Agentic A.I.</a></li>
            <li><a href="<?= SITE_URL;?>services/artificial-intelligence/">Artificial Intelligence</a></li>
            <li><a href="<?= SITE_URL;?>services/machine-learning/">Machine Learning</a></li>
            <li><a href="<?= SITE_URL;?>services/data-engineering/">Data Engineering</a></li>
            <li><a href="<?= SITE_URL;?>services/data-analysis/">Data analysis</a></li>
            <li><a href="<?= SITE_URL;?>services/data-management/">Data Management</a></li>
            <li><a href="<?= SITE_URL;?>services/business-intelligence/">Business intelligence</a></li>
            <li><a href="<?= SITE_URL;?>services/data-science/">Data Science</a></li>
             
           
          </ul>
        </div>
        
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
            <li><a href="<?= SITE_URL;?>about-us/#team">Team</a></li>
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
				    <li><a href="<?= SITE_URL;?>services/generative-and-agentic-ai/">Generative and Agentic A.I.</a></li>
            <li><a href="<?= SITE_URL;?>services/artificial-intelligence/">Artificial Intelligence</a></li>
            <li><a href="<?= SITE_URL;?>services/machine-learning/">Machine Learning</a></li>
            <li><a href="<?= SITE_URL;?>services/data-engineering/">Data Engineering</a></li>
            <li><a href="<?= SITE_URL;?>services/data-analysis/">Data analysis</a></li>
            <li><a href="<?= SITE_URL;?>services/data-management/">Data Management</a></li>
            <li><a href="<?= SITE_URL;?>services/business-intelligence/">Business intelligence</a></li>
            <li><a href="<?= SITE_URL;?>services/data-science/">Data Science</a></li>
              </ul>
            </div>
          </div>
        </div>
 

         
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="footer-bottom text-center mt-4 d-flex flex-md-row flex-column gap-3 align-items-left justify-content-center" style="font-weight:200;">
      	<div class="row"><p>© 2024 - <?= date('Y'); ?> SmiloData.com <br>
        <a href="<?= SITE_URL;?>terms-of-service/" class="me-2" style="font-weight:200;">Terms of Service</a> 
        <a href="<?= SITE_URL;?>privacy-policy/" class="me-2" style="font-weight:200;">Privacy Policy</a> 
         <a href="<?= SITE_URL;?>sitemap.xml" class="" style="font-weight:200;">Site Map</a></p>
        </div>
    </div>
  </div>
</footer>