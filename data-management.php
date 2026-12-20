<?php
require_once(__DIR__ .'/core/main-core.php'); 

$page_name = 'Data Management';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$pageUrl="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$serviceType = 'Data Management'; // <-- You can set this dynamically based on context
$nav_title="Data Management";
$title1 = 'Data Management';
?>
 

<!DOCTYPE html>
<html lang="en">
<?php 
     require_once(__DIR__ .'/plugins/head.php');
?>

<body class="index-page">

<?php 
    require_once(__DIR__ . '/plugins/header.php');
?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section text-md-start text-center hero-banner" style="max-height:70vh">

        <img src="<?= ASSET_URL;?>img/data-management.jpg" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                 <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= SITE_URL.'services/';?>">Services</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="<?= $pageUrl; ?>"><?= $page_name; ?></a></li>
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-5 py-5">
                    <h2>Data Management</h2>
                    <h3>The Engine Room of Modern Data-Driven Enterprises</h3>
                    <p class="mt-md-3 mt-5">Embark on the journey of digital transformation with data management rooted in excellence</p>
                    
                </div>
            </div>
        </div>
    </section>


    <section class="section list_data">
        <div class="container">
            <div class="text-center section-title" >
                        <h2 class="">Easing the way to data Management</h2>
                       
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Data Governance</h2>
                                <p>Data without discipline leads to disorder. Our governance model sets the rules for
                                how data is defined, managed, and trusted—ensuring every data point is accurate,
                                consistent, and ready for use when it matters most.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Data Storage</h2>
                                <p>Not all data is created equal—and neither is how it’s stored. We architect storage
                                solutions that scale, combining cloud platforms, warehouses, and lakes to handle
                                structured and unstructured data with speed, control, and flexibility.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Data Security &amp; Privacy</h2>
                                <p>We don’t just protect data—we design for trust. From end-to-end encryption to role-
                                based access and compliance-first architecture, our approach secures your data
                                from threats while respecting privacy at every level</p>
                            </div>
                        </div>
                      
                    </div>

        </div>
    </section>

    <section  class="data_driven section" style="background: #F2ECFF;">
        <div class="container" >
            <div class=" section-title text-center justify-content-center" >
                <h2 class="text-dark">Unlocking Business Potential <br>with Data-Driven Solutions</h2>
                <p class="text-dark " style="font-size: 18px;">SmiloData helps enterprises boost efficiency and productivity through well-managed data engineering and data science initiatives that align with business goals. Partnering with Fortune 500 companies, we create and implement data-driven frameworks that optimize technology, processes, and organizational changes. Our data consultants offer the right strategies and tools to enhance or develop data frameworks that support both short- and long-term business objectives.</p>
            
            </div>
        </div>
       
       
    </section>
     <!-- Card Section Overlapping -->
     <div class="container pb-5"> 
            <div class="card-wrapper1 text-center d-flex justify-content-center">
              
                <div class="video-wrapper w-100">
                    <div class="video-container" id="video-container">
                        <video controls id="video" preload="metadata" poster="<?= ASSET_URL;?>img/service-1.png">
                            <source src="//cdn.jsdelivr.net/npm/big-buck-bunny-1080p@0.0.6/video.mp4" type="video/mp4">
                        </video>

                        <div class="play-button-wrapper">
                            <div title="Play video" class="play-gif" id="circle-play-b">
                                <!-- SVG Play Button -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
                                    <path d="M40 0a40 40 0 1040 40A40 40 0 0040 0zM26 61.56V18.44L64 40z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                
              
            </div>
            <div class="d-flex justify-content-center mt-4">
                <div class="w-75"><p>Listen to The CPG Guys podcast as they interview Sigmoid’s CTO, Mayur Rustagi, and Mondelēz’s SVP of Supply Chain – Strategy and Transformation, Frank Cervi on what makes for a successful data management strategy for CPG companies.</p></div></div>
        </div>



    <!-- Features Cards Section -->


    <!-- <section  class="highlight-section section" style="    padding: 4rem 1rem 25rem;background: #7336F1;"> -->
    <section  class="section_innovation section position-relative" style="background: #7336F1;">
        <div class="decor-lines1"><img src="<?= ASSET_URL;?>img/small-img1.png"></div>
        <div class="container" >
            <div class=" section-title" >
                <h2 class="text-white">Leading a data strategy that drives<br> innovation across the enterprise</h2>
                
            
            </div>
        </div>

        <div class="container">
            <div class="" >
              <div class="swiper init-swiper">
                            <script type="application/json" class="swiper-config">
                                {
                                "loop": true,
                                "speed": 600,
                                "autoplay": {
                                    "delay": 9000
                                },
                                "slidesPerView": "auto",
                                "pagination": {
                                    "el": ".swiper-pagination",
                                    "type": "bullets",
                                    "clickable": true
                                },
                                "breakpoints": {
                                    "320": {
                                    "slidesPerView": 1,
                                    "spaceBetween": 40
                                    },
                                    "480": {
                                    "slidesPerView": 1,
                                    "spaceBetween": 60
                                    },
                                    "640": {
                                    "slidesPerView":2,
                                    "spaceBetween": 80
                                    },
                                    "992": {
                                    "slidesPerView": 2,
                                    "spaceBetween": 120
                                    }
                                }
                                }
                            </script>
                            <div class="swiper-wrapper align-items-center py-5">
                        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec1.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Master Data Management (MDM)</h5>
                                            <p class="mt-4 " style="font-size:14px">Establish consistency across business units by maintaining accurate, centralized
                                            master records for core entities.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec2.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Data Governance &amp; Policy Enforcement</h5>
                                            <p class="mt-4 " style="font-size:14px">Build a culture of responsible data usage by establishing rules, accountability, and
                                            clear ownership across the organization. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/sec3.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Metadata Management &amp; Data Lineage</h5>
                                            <p class="mt-4" style="font-size:14px">Visualize and trace data movement across systems to improve transparency, trust,
                                            and auditability.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>




            </div>
        </div>
       
       
    </section>

   
      
  
    <section  class="section-choice section">

      <div class="container ">

          <!-- Section Title -->
          <div class=" section-title text-center" >
                <h2 style="color: #2D087A;">Why Choose SmiloData</h2>
            </div><!-- End Section Title -->
             <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/dec1.jpg" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Data Governance &amp; Compliance</h4>
                                <p style="font-size:14px;">Implement strong governance frameworks to maintain data integrity, security,
                                and regulatory compliance.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec2.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>Master Data Management (MDM)</h4>
                                <p style="font-size:14px;">Unify critical data domains to establish a trusted single source of truth across
                                your organization.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec3.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>Metadata &amp; Lineage Tracking</h4>
                                <p style="font-size:14px;">Gain full visibility into data flow and transformations to improve trust and audit
                                readiness.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>           

        </div>

    </section>


    <section  class="section-offer section">

        <div class="container ">

            <!-- Section Title -->
            <div class=" section-title text-center" >
                <h2 style="color: #2D087A;">Explore our other data and analytics offerings</h2>
            </div><!-- End Section Title -->

            <div class="row g-5 ">

                <div class="col-xl-4 col-md-6 mb-3" >
             <a href="<?= SITE_URL;?>services/business-intelligence/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special4.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Business Intelligence</h4>
                    <p>We use Power BI to turn scattered data into sharp, visual stories that guide real decisions. It’s not just business intelligence—it’s clarity on demand.</p>

                     
                </div>
            </div></a>
          </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-3" >
            <a href="<?= SITE_URL;?>services/artificial-intelligence/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special5.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Artificial Intelligence</h4>
                    <p>we harness the power of Artificial Intelligence to help businesses unlock smarter, faster, and more efficient decision-making.</p>
 
                </div>
            </div></a>
          </div><!-- End Feature Borx-->

               
          <div class="col-xl-4 col-md-6 mb-3" >
           <a href="<?= SITE_URL;?>services/machine-learning/"> <div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special6.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Machine Learning</h4>
                    <p>At SmiloData, our team of skilled data engineers and machine learning experts brings deep expertise across supervised learning, unsupervised learning, reinforcement learning, and semi-supervised learning.</p>
 
                </div>
            </div></a>
          </div><!-- End Feature Borx-->


            </div>       

        </div>

    </section>


    <section class="call-to-action-2 section dark-background">

        <div class="container">
            <div class="d-flex justify-content-center align-items-center text-md-start text-center">
                <div class="connect-section1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                    <h2>Develop Data Maturity &<br>  Strategy Framework for<br> Analytics Success</h2>
                    </div>
                    <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                    <a href="<?= SITE_URL;?>contact-us/" class="btn connect-btn w-75 w-sm-100">Contact Us</a>
                    </div>
                </div>
                <div class="decor-lines5" ><img src="<?= ASSET_URL;?>img/small-img.png"></div>
                </div>

            </div>
       
        </div>

    </section>


    <section  class="success-story section" style="background: #EDE4FF;">
       
        <div class="container" >
            <div class=" section-title text-center" >
                <h2 class="" style="color: #2D087A;">Customer Success Stories</h2>
            
            </div>
        </div>

        <!-- Card Section Overlapping -->
       <div class="container"> 
            <div class="">
                <div class="container">
                   <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Master Data Management for FMCG</h6>
                                        <p class="mt-4 mb-4 ">Centralized product and supplier records for a consumer goods enterprise, reducing  data redundancy by 95% and improving supply chain accuracy.</p>
                                    </div>
                                    <!-- <p class="fw-medium mt-5">Name</p> -->
                                    <div>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                    </div>
                                    
                                </div>

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                   <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">HIPAA-Compliant Data Governance</h6>
                                        <p class="mt-4 mb-4 ">Created a compliant data governance framework for a healthcare firm, improving data traceability and security across systems.</p>
                                    </div>
                                    <!-- <p class="fw-medium mt-5">Name</p> -->
                                    <div>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                    </div>
                                    
                                </div>

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                   <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Enterprise Metadata Repository for IT</h6>
                                        <p class="mt-4 mb-4 ">SDesigned an organization-wide data catalog that improved metadata visibility and asset discoverability across departments.</p>
                                    </div>
                                    <!-- <p class="fw-medium mt-5">Name</p> -->
                                    <div>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                        <i class="bi bi-star-fill" style="color:#7336F1;"></i>
                                    </div>
                                    
                                </div>
                            </div>
                </div>
            </div>
        </div>
       
    </section>
     



    <section>
        <div class="container">
            <div class=" section-title " >
                <h2 >FAQ’s</h2>
            </div>
            <div class="container">
                <div class="row align-items-start">
                    <!-- Left Column -->
                    <div class="col-lg-8">
                              <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        What is your approach to data governance?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We implement end-to-end governance strategies including access control, data
                                    lineage, cataloging, and regulatory compliance, all tailored to your environment.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        Do you offer solutions for metadata and data cataloging?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes—we set up tools like Azure Purview to make your data searchable,
                                    understandable, and easier to govern across teams.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        How do you manage sensitive and regulated data?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We use best-in-class practices for encryption, RBAC (role-based access control),
                                    and compliance frameworks like GDPR, HIPAA, and ISO standards.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Do you support Master Data Management (MDM)?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Absolutely. We create centralized sources of truth for your core business
                                    entities—customers, vendors, products—improving consistency across systems.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        How do you help with data quality and integrity?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We automate data validation, deduplication, and profiling to ensure your data staysclean, consistent, and analytics-ready.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                      
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-4">
                        <img src="<?= ASSET_URL;?>img/services-3.png" alt="FAQ Image"
                            class="img-fluid faq-image w-100 d-md-block d-none">
                    </div>
                </div>
            </div>
        </div>
    </section>


 <?php include_once('plugins/home_footer_caller.php'); ?>



  </main>

  <?php 
        require_once(__DIR__ . '/plugins/footer.php');
        require_once(__DIR__ . '/plugins/script.php');
    ?>

<script>
  const video = document.getElementById("video");
const circlePlayButton = document.getElementById("circle-play-b");

function togglePlay() {
	if (video.paused || video.ended) {
		video.play();
	} else {
		video.pause();
	}
}

circlePlayButton.addEventListener("click", togglePlay);
video.addEventListener("playing", function () {
	circlePlayButton.style.opacity = 0;
});
video.addEventListener("pause", function () {
	circlePlayButton.style.opacity = 1;
});

  </script>





</body>

</html>