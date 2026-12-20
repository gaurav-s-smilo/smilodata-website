<?php
require_once(__DIR__ .'/core/main-core.php'); 

$page_name = 'Business Intelligence';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$pageUrl="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$serviceType = 'Business Intelligence'; // <-- You can set this dynamically based on context
$nav_title="Business Intelligence";
$title1 = 'Business Intelligence';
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

        <img src="<?= ASSET_URL;?>img/business-intelligence.jpg" alt=""  class="w-100">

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
                    <h2>Business Intelligence</h2>
                    <h3>The Engine Room of Modern Data-Driven Enterprises</h3>
                    <p class="mt-md-3 mt-5">Embark on the journey of digital transformation with business intelligence rooted in excellence</p>
                    
                </div>
            </div>
        </div>
    </section>


    <section class="section list_data">
        <div class="container">
             <div class="text-center section-title" >
                        <h2 class="">What Power BI can do for you?</h2>
                        <p>We use Power BI to turn scattered data into sharp, visual stories that guide real
                        decisions. It’s not just business intelligence—it’s clarity on demand.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Strategic BI with Purpose</h2>
                                <p>We don’t just build dashboards—we build direction. Using Power BI, we craft a
                                Business Intelligence strategy that’s tightly aligned with your goals. By connecting
                                critical data sources and setting intentional targets, every insight is designed to push
                                your business forward.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Performance Management</h2>
                                <p>GReal-time KPIs, crystal-clear visibility. Power BI drives our performance management
                                systems, offering live tracking of the metrics that matter most. From department-level
                                outcomes to company-wide progress, we turn numbers into narratives—and action.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Dashboards That Do More</h2>
                                <p>AForget static charts. Our Power BI dashboards are interactive, intuitive, and built for
                                decision-makers. Designed for clarity and speed, they bring your data to life—so
                                stakeholders can spot trends, dive deep, and move faster with confidence.</p>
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
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Self-Service BI Enablement</h5>
                                            <p class="mt-4 " style="font-size:14px">Empower users to explore, analyze, and act on data independently, without waiting
                                            for technical support.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec2.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Executive Dashboard Development</h5>
                                            <p class="mt-4 " style="font-size:14px">Equip leadership with real-time, high-level insights to steer strategy and performance. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/sec3.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Embedded Analytics Solutions</h5>
                                            <p class="mt-4" style="font-size:14px">Put insights where users need them by embedding live dashboards into business
                                            workflows and applications.</p>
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
                                <h4>Data Visualization &amp; Dashboards</h4>
                                <p style="font-size:14px;">Turn raw data into compelling visuals and interactive dashboards for fast,
                                clear insights.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec2.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>Self-Service Analytics</h4>
                                <p style="font-size:14px;">Empower business users to explore and analyze data independently with
                                intuitive BI tools.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec3.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>KPI Tracking &amp; Performance Monitoring</h4>
                                <p style="font-size:14px;">Track strategic metrics in real time to guide decisions, measure impact, and
                                optimize performance.</p>

                            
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
            <a href="<?= SITE_URL;?>services/data-management/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special3.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Data Management</h4>
                    <p>Data without discipline leads to disorder. Our governance model sets the rules for how data is defined, managed, and trusted—ensuring every data point is accurate, consistent, and ready for use when it matters most.</p>

                     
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
                                        <h6 class="fw-bold mt-4">Logistics KPI Dashboards in Power BI</h6>
                                        <p class="mt-4 mb-4 ">Transformed daily operations with real-time dashboards for a global logistics firm,cutting reporting time by 70% and improving route optimization.</p>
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
                                        <h6 class="fw-bold mt-4">Self-Service BI in Manufacturing</h6>
                                        <p class="mt-4 mb-4 ">Empowered 500+ employees at an auto manufacturer with drag-and-drop analytics, eliminating delays in accessing operational metrics.</p>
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
                                        <h6 class="fw-bold mt-4">C-Level Decision Intelligence for SaaS</h6>
                                        <p class="mt-4 mb-4 ">Built leadership dashboards with executive-level KPIs for a SaaS firm, helping the team make faster strategic calls and track real-time targets.</p>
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
                                        What do you deliver in Business Intelligence?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We transform your raw data into powerful dashboards and interactive reports that
                                    guide real-time decisions across your organization.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        Which BI platforms do you work with?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Our team has deep expertise in Power BI, Tableau, and Looker—connecting them to
                                    robust cloud data models for consistent reporting.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Do you build customized dashboards by department?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. We tailor BI solutions to match each team&#39;s needs—from executive dashboards
                                    to operations tracking and financial scorecards.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        How do you maintain accuracy and consistency in BI reports?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We use standardized metrics, certified datasets, and centralized semantic layers to
                                    ensure your reports are accurate and trusted.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        Can you train our teams to use BI tools effectively?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Of course. We offer hands-on training, documentation, and support to help your staff
                                    get the most out of your BI investment.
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