<?php
require_once(__DIR__ .'/core/main-core.php'); 

$page_name = 'Machine Learning';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$pageUrl="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$serviceType = 'Machine Learning'; // <-- You can set this dynamically based on context
$nav_title="Machine Learning";
$title1 = 'Machine Learning';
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

        <img src="<?= ASSET_URL;?>img/machine-learning.jpg" alt=""  class="w-100">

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
                    <h2>Machine Learning</h2>
                    <h3>The Engine Room of Modern Data-Driven Enterprises</h3>
                    <p class="mt-md-3 mt-5">Embark on the journey of digital transformation with Machine learning rooted in excellence</p>
                    
                </div>
            </div>
        </div>
    </section>


    <section class="section list_data">
        <div class="container">
             <div class="text-center section-title" >
                        <h2 class="">What Power Machine Learning can do for you?</h2>
                        <p>At SmiloData, our team of skilled data engineers and machine learning experts brings deep
                        expertise across supervised learning, unsupervised learning, reinforcement learning, and
                        semi-supervised learning.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Supervised Learning</h2>
                                <p>Supervised learning uses labeled data, where each input is paired with a known output.
                                The model learns to map inputs to outputs by finding patterns in the training data.
                                It’s widely used for classification (e.g., email spam detection) and regression (e.g., price
                                prediction).
                               </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Unsupervised Learning</h2>
                                <p>Reinforcement learning trains an agent to make decisions by interacting with an
                                environment.
                                The agent learns by receiving rewards or penalties based on its actions.
                                Over time, it improves its strategy to maximize long-term rewards.
                               </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Semi-Supervised Learning</h2>
                                <p>Semi-supervised learning combines a small amount of labeled data with a large amount of
                                unlabeled data.
                                It’s useful when labeling is expensive or time-consuming, but vast amounts of raw data are
                                available.
                                The model leverages both types of data to learn more effectively than using labeled data
                                alone.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Reinforcement Learning</h2>
                                <p>Reinforcement learning trains an agent to make decisions by interacting with an
                                environment.
                                The agent learns by receiving rewards or penalties based on its actions.
                                Over time, it improves its strategy to maximize long-term rewards.
                                </p>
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
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Predictive Model Development</h5>
                                            <p class="mt-4 " style="font-size:14px">Design robust models that turn historical and real-time data into actionable forecasts,
                                            classifications, and optimizations.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec2.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Automated Machine Learning Pipelines</h5>
                                            <p class="mt-4 " style="font-size:14px">Boost efficiency and agility with automated, modular workflows for model
                                            development and deployment. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/sec3.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Model Monitoring &amp; Drift Detection</h5>
                                            <p class="mt-4" style="font-size:14px">Ensure long-term model performance and adaptability by detecting changes in data
                                            patterns and retraining as needed.</p>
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
                                <h4>Predictive Analytics</h4>
                                <p style="font-size:14px;">Forecast trends and future behavior using advanced algorithms trained on
                                historical data.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec2.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>Model Development &amp; Deployment</h4>
                                <p style="font-size:14px;">Build, train, and deploy scalable models integrated with business applications
                                for real-time insights.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec3.jpg" class="w-100"/>
                            <div class="content py-4">
                                <h4>Continuous Model Improvement</h4>
                                <p style="font-size:14px;">Ensure model accuracy with ongoing evaluation, retraining, and performance
                                tuning.</p>

                            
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
              <a href="<?= SITE_URL;?>services/data-engineering/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special1.png" class="w-100"/>
                <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Data Engineering</h4>
                    <p>We specialize in building modern, enterprise-grade data architectures—engineered for scale, speed, and reliability. </p>
                    
                </div> 
            </div> </a>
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
                                    <h6 class="fw-bold mt-4">Predictive Maintenance in Manufacturing</h6>
                                    <p class="mt-4 mb-4 ">Deployed ML models that monitored equipment behavior to flag potential failures, reducing unplanned downtime by 50% in a smart factory setup.</p>
                                </div>
                                <p class="fw-medium mt-5">Name</p>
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
                                    <h6 class="fw-bold mt-4">Risk Scoring for Lending Intelligence </h6>
                                    <p class="mt-4 mb-4 ">We enabled a loan firm to screen applicants more accurately by developing a
                                    creditworthiness model that improved approval precision by 30%.</p>
                                </div>
                                <p class="fw-medium mt-5">Name</p>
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
                                    <h6 class="fw-bold mt-4">Churn Detection for Telecom Provider</h6>
                                    <p class="mt-4 mb-4 ">Identified patterns in user activity and billing cycles using ML, enabling a telecom to proactively retain 22% more customers.</p>
                                </div>
                                <p class="fw-medium mt-5">Name</p>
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
                                        How do you approach machine learning projects?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We build end-to-end ML solutions—everything from data preprocessing and model
                                    training to deployment and performance monitoring.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        What types of models do you specialize in?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Our team delivers models for forecasting, churn prediction, recommendations, fraud
                                    detection, image recognition, and beyond.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        What platforms do you use for ML development?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We work with Azure ML, Databricks, scikit-learn, PyTorch, TensorFlow, and
                                    MLflow—choosing the right stack for each project.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        How do you manage machine learning in production?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We implement MLOps pipelines for model versioning, testing, deployment, and
                                    monitoring—keeping models reliable and up to date.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        Can you explain your retraining and monitoring process?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We use automated triggers for model drift and performance tracking. When accuracy
                                    declines, models are retrained using fresh data to stay relevant.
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