<?php
require_once(__DIR__ . '/config.php');
$page_title = "About Us";
$nav_title = "about-us";

?>

<!DOCTYPE html>
<html lang="en">
<?php 
        require_once(__DIR__ . '/plugins/head.php');
?>

<body class="index-page">

<?php 
        require_once(__DIR__ . '/plugins/header.php');
?>

  <main class="main">

   <!-- Hero Section -->
    <section id="hero" class="hero section text-md-start text-center hero-banner" style="max-height:80vh;">

        <img src="<?= ASSET_URL;?>img/about-banner.png" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                 <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item active"><a href="<?= SITE_URL.'about-us/';?>">About Us</a></li>
                </ol>
             
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-5 py-5">
                    <h2>With SmiloData</h2>
                    <h3>your data thinks smarter and drives intelligent outcomes.</h3>
                    <p class="mt-md-3 mt-5">Transform your data into real-time, intelligent decisions<br>— at scale.</p>
                    
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->



    <!-- About Section -->
    <section  class="key-section section" style="background: #F2ECFF;">

      <div class="container" >

        <div class="row gx-4 align-items-center justify-content-between">

          <div class="col-md-5" >
            <div class=" section-title" >
                <h2>Modern Data, Smarter Decisions</h2>
                <p style="font-size: 18px;color: #6C6A70;">We build intelligent data ecosystems that empower enterprises to:</p>
          
            </div>
          </div>
          <div class="col-md-7">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-white border-0 d-flex flex-column gap-3 px-3 py-5 rounded-4 mt-3">
                            <h4 style="color: #000;">Key Impact Areas</h4>
                            <div><i class="bi bi-check-lg"></i> <span>Predict market trends</span></div>
                            <div><i class="bi bi-check-lg"></i> <span>Automate critical decisions</span></div>
                            <div><i class="bi bi-check-lg"></i> <span>Unlock deep business intelligence</span></div>
                            <div><i class="bi bi-check-lg"></i> <span>Scale data operations with ease</span></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                            <div class="card bg-white border-0 d-flex flex-column gap-3 px-3 py-5 rounded-4 mt-3">
                                <h4 style="color: #000;">Our Core Offerings</h4>
                                <div><i class="bi bi-check-lg"></i> <span>Data Architecture Modernization</span></div>
                                <div><i class="bi bi-check-lg"></i> <span>Cloud-Native Data Platforms</span></div>
                                <div><i class="bi bi-check-lg"></i> <span>Applied AI & ML Models</span></div>
                                <div><i class="bi bi-check-lg"></i> <span>Custom Analytics Dashboards</span></div>
                            </div>
                            
                    </div>
                </div>
          </div>
       
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Features Section -->
    <section  class="enablers section">

        <div class="container">

            <!-- Section Title -->
            <div class=" section-title text-center" >
                <h2>More Than Data Experts. We’re Business Enablers.</h2>
                <p>We go beyond tech to deliver real-world impact—powered by these core principles.</p>
            </div><!-- End Section Title -->

            <div class="card mt-5 p-4" style="box-shadow: 0px 0px 24px 1px rgba(0, 0, 0, 0.08); border: none!important">
                <div class="row gx-5 justify-content-center">
                    <div class="col-md-5 mt-3 mb-3">
                      <img src="<?= ASSET_URL;?>img/about-2.png" class="w-100"/>
                    </div>

                    <div class="col-md-7">
                      <div class="d-flex flex-column gap-2  mt-3 mt-md-4">
                            <div class="no-card">
                                <h5>AI-Powered Precision</h5>
                                <p>Deploy models that continuously learn and adapt to your evolving data.</p>
                                <hr class="my-4">
                            </div>

                            <div class="no-card">
                                <h5>Faster Time-to-Value</h5>
                                <p>Rapid execution using proven frameworks means impact, faster.</p>
                                <hr class="my-4">
                            </div>

                            <div class="no-card">
                                <h5>Business-First Thinking</h5>
                                <p>Every project aligns with real business KPIs—not just technical success.</p>
                                <hr class="my-4">
                            </div>

                            <div class="no-card">
                                <h5>Full-Stack Expertise</h5>
                                <p>From data ingestion to predictive intelligence—we handle it all.</p>
                                
                            </div>
                            
                            
                      </div>
                    </div>
                </div>
            </div>
         
      
        </div>

    </section><!-- /Features Section -->



  
    <section  class="highlight-section section">
        <div class="decor-lines1"><img src="<?= ASSET_URL;?>img/small-img1.png"></div>
        <div class="container" >
            <div class=" section-title text-center" >
                <h2 class="text-white">Turning Data into Business Wins</h2>
                <p class="text-white" style="font-size: 18px;">SmiloData turns innovation into impact. Our AI and data solutions have helped global enterprises save costs,<br> optimize operations, and accelerate decisions—at scale.</p>
            
            </div>
        </div>
       
       
    </section>
     <!-- Card Section Overlapping -->
     <div class="container"> 
            <div class="card-wrapper">
                <div class="container">
                    <div class="card-container d-flex flex-row gap-3 pb-3">
                        <!-- Card 1 -->
                        <div class="scroll-card">
                            <h3>95%</h3>
                            <h6 class="fw-bold mt-3">Forecasting Accuracy for <br>Leading Retailer</h6>
                            <p class="mt-4 ">AI-powered demand models helped optimize inventory, cut down wastage, and boost on-shelf availability.</p>
                            <!-- <p class="fw-medium gap-6">Retail Company</p>
                            <div class="circle-icon">→</div> -->
                        </div>

                        <!-- Card 2 -->
                        <div class="scroll-card">
                            <h3>80%</h3>
                            <h6 class="fw-bold mt-3">Reduction in Manual <br>Reporting Time</h6>
                            <p class="mt-4">Cloud-based automation replaced spreadsheets for a national healthcare network—freeing
                                up teams
                                to focus on insights, not reports.</p>
                            <!-- <p class="fw-medium gap-6">Retail Company</p>
                            <div class="circle-icon">→</div> -->
                        </div>

                        <!-- Card 3 -->
                        <div class="scroll-card">
                            <h3>$10M</h3>
                            <h6 class="fw-bold mt-3">Annual Savings via AI <br> Optimization</h6>
                            <p class="mt-4">A global brand slashed yearly costs by optimizing pricing with AI trained on historical
                                and
                                market data.</p>
                            <!-- <p class="fw-medium gap-6">Retail Company</p>
                            <div class="circle-icon">→</div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>





    <!-- Features Cards Section -->



    <section  class=" section">

        <div class="container ">
            <div class=" section-title text-center" >
                <h2 >A Global Footprint with Local Expertise</h2>
                <p>With delivery hubs across North America, Europe, and Asia, we bring global intelligence with regional understanding— <br>so you get world-class execution that feels local.</p>
            </div><!-- End Section Title -->

            <div class="row mt-5">
                <img src="<?= ASSET_URL;?>img/about-3.png" class="w-100 "/> 
            </div>
        </div>

    </section><!-- /Features Cards Section -->





    <!-- Services Section -->
    <section class="position-relative section core_section" style="background: #7336F1;">
        <div class="decor-lines1"><img src="<?= ASSET_URL;?>img/small-img1.png" /></div>

      	<div class="container" >
        	<div class="row g-5">
        		<div class="col-md-5">
                    <img src="<?= ASSET_URL;?>img/about-4.png" class="w-100"/>
				</div>
                <div class="col-md-7 py-md-5 py-2">
                    <h6 class="text-white mb-4">Core Beliefs</h6>
                    <h3 class="text-white mb-4">Driven by Data. <br>Grounded in Values.</h3>

                    <div class="row">
                        <div class="col-md-6 py-2">
                            <span class="text-white fs-5 fw-semibold ">Curiosity with Purpose</span>
                            <p class="text-white mt-2">We ask better questions to build better solutions.</p>
                        </div>
                        <div class="col-md-6  py-2">
                            <span class="text-white fs-5 fw-semibold">Transparency by Default</span>
                            <p class="text-white mt-2">Clear communication, always.</p>
                        </div>
                        <div class="col-md-6  py-2">
                            <span class="text-white fs-5 fw-semibold">Excellence at Scale</span>
                            <p class="text-white mt-2">Engineering rigor, no matter how complex the challenge.</p>
                        </div>
                        <div class="col-md-6  py-2">
                            <span class="text-white fs-5 fw-semibold">Empathy in Tech</span>
                            <p class="text-white mt-2">Because every algorithm solves a human problem.</p>
                        </div>
                    </div>
                </div>

        	</div>
		</div>

    </section><!-- /Services Section -->


   
    <section class="team section">
        <!-- Section Title -->
        <div class=" section-title text-center" >
            <h2 >Together We’re Building Awesomeness</h2>
            <h6 style="color:#000;">Our Team</h6>
        </div><!-- End Section Title -->

        <div class="container mt-5">
            <div class="team-container">
 
                <div class="custom_grid d-flex flex-column gap-3">
                    <div class="position-relative">
                        <img src="<?= ASSET_URL;?>img/team/amar.png" class="w-100" />
                        <a href="https://www.linkedin.com/in/amarnath-mathavan-35836411a" class="link-bg" target="_blank" ><i class="fab fa-linkedin-in" style="font-size:18px;"></i></a>
                    </div>
                    <h5>Amar</h5>
                </div>

                <div class="custom_grid d-flex flex-column gap-3">
                    <div class="position-relative"><img src="<?= ASSET_URL;?>img/team/team1.png" class="w-100" /></div>
                    <h5>Rajesh</h5>
                    <p>Founder &amp; Managing Director</p>
                </div>

                <div class="custom_grid d-flex flex-column gap-3">
                    <div class="position-relative">
                        <img src="<?= ASSET_URL;?>img/team/ritima.png" class="w-100" />
                        <a href="https://www.linkedin.com/in/rimita-kumar-b4124b34b/" class="link-bg" target="_blank"><i class="fab fa-linkedin-in" style="font-size:18px;"></i></a>
                    </div>
                    <h5>Rimita</h5>
                    <p>Director &amp; HR Manager</p>
                </div>

                <div class="custom_grid d-flex flex-column gap-3">
                    <div class="position-relative"><img src="<?= ASSET_URL;?>img/team/team1.png" class="w-100" /></div>
                    <h5>Pavan</h5>
                    <p>Business Development Manager</p>
                </div>

                <div class="custom_grid d-flex flex-column gap-3">
                    <div class="position-relative"><img src="<?= ASSET_URL;?>img/team/team1.png" class="w-100" /></div>
                    <h5>Ravichandran</h5>
                    <p>Strategic Advisor</p>
                </div>
                             
            </div>

        </div>
    </section>


    <section id="call-to-action-2" class="call-to-action-2 section position-relative" style="background: #F2ECFF;">
        <div class="decor-lines3"><img src="<?= ASSET_URL;?>img/small-img2.png"></div>
            <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-6">
                <div class="">
                    <h3>With the right team and the right direction, even the longest journey leads to the right destination</h3>
                    
                </div>
                </div>
            </div>
        </div>

    </section>

<section  class="call-to-action-2 section dark-background" >

      <div class="container">
        <div class="d-flex justify-content-center align-items-center text-md-start text-center">
            <div class="connect-section1">
              <div class="row align-items-center">
                <div class="col-md-8">
                  <h2>Transform Your Business<br> with Data-Driven<br> Decisions</h2>
                </div>
                <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                  <a href="<?= SITE_URL.'contact-us/'; ?>" class="btn-white mt-3 " style="margin-let: 40px;" >Contact Us</a>
                </div>
              </div>
              <div class="decor-lines1"><img src="<?= ASSET_URL;?>img/small-img.png" /></div>
            </div>

        </div>
       
      </div>

</section>

 





  </main>

  <?php 
        require_once(__DIR__ . '/plugins/footer.php');
        require_once(__DIR__ . '/plugins/script.php');
    ?>







</body>

</html>