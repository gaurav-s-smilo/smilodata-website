<?php
require_once(__DIR__ .'/core/main-core.php'); 

$page_name = 'Generative and Agentic AI';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$pageUrl="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$serviceType = 'Artificial Intelligence'; // <-- You can set this dynamically based on context
$nav_title="Artificial Intelligence";
$title1 = 'Artificial Intelligence';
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

        <img src="<?= ASSET_URL;?>img/genai-banner.jpg" alt=""  class="w-100">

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
                    <h2>Generative and Agentic AI</h2>
                    <h3>The Engine Room of Modern Data-Driven Enterprises</h3>
                    <p class="mt-md-3 mt-5">Embark on the journey of digital transformation with Artificial Intelligence rooted in excellence</p>
                    
                </div>
            </div>
        </div>
    </section>


    <section class="section list_data">
        <div class="container">
             <div class="text-center section-title" >
                        <h2 class="">Generative AI (Gen AI) Solutions</h2>
                        <p>Generative AI is revolutionizing how businesses create, automate, and interact using AI-driven content generation. At SmiloData, we help organizations harness Gen AI to drive innovation, efficiency, and personalization at scale.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Custom LLM & AI Agent Development </h2>
                                <p>Build tailored AI models and intelligent agents that understand your business context.</p>
                                <ul>
                                   <li>Fine-tune Large Language Models (LLMs) for domain-specific tasks</li>
                                   <li>Deploy Retrieval-Augmented Generation (RAG) pipelines</li>
                                   <li>Integrate AI agents into enterprise workflows and APIs</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Gen AI for Business Automation</h2>
                                <p>Automate repetitive tasks and streamline operations using AI-driven content generation.</p>
                                <ul>
                                   <li>Auto-generate reports, emails, meeting summaries</li>
                                   <li>Intelligent document processing & data extraction</li>
                                   <li>AI-based knowledge assistants for internal teams</li>
                                </ul>

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">AI-Powered Customer Experiences</h2>
                                <p>Elevate customer service and engagement with conversational Gen AI tools</p>
                                <ul>
                                   <li>Multilingual virtual assistants and support chatbots</li>
                                   <li>AI content generators for marketing and personalization</li>
                                   <li>Voice and text-based interactive AI for websites and apps</li>
                                </ul>
                            </div>
                        </div>
                        
                    </div>

        </div>
    </section>

    <section  class="data_driven section" style="background: #F2ECFF;">
        <div class="container" >
            <div class=" col-9 section-title  justify-content-center m-auto" >
                <h2 class="text-dark text-center">Unlocking Business Potential with <br> Generative & Agentic AI</h2>
                <p class="text-dark tect-left" style="font-size: 18px;">At SmiloData, we empower enterprises to accelerate innovation and decision-making by harnessing the power of Generative AI and Agentic AI. Our AI-driven solutions go beyond automation—enabling intelligent content creation, adaptive decision support, and autonomous process optimization. From Fortune 500 companies to agile startups, we design and deploy AI frameworks that seamlessly integrate with existing systems, enhance team capabilities, and drive scalable business transformation. With expert AI consultants guiding your journey, we deliver strategies and tools that align with both your short-term wins and long-term vision.</p>
            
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
                <div class="w-75"><p>Explore how Generative AI is transforming industries.
Watch how real-world applications and expert insights on GenAI is helping businesses evolve, innovate, and scale. Don’t miss out on the strategies that are shaping the future of data, creativity, and decision-making.</p></div></div>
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
                                        <div class="card p-3 rounded-4 border-0 w-100" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec1.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">AI-Powered Applications</h5>
                                            <p class="mt-4 " style="font-size:14px">Transform operations, customer experience, and decision-making with tailor-made AI
                                            systems that address your unique business challenges.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0 w-100" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/sec2.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Ethical and Explainable AI</h5>
                                            <p class="mt-4 " style="font-size:14px">Drive adoption and accountability by ensuring </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0 w-100" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/sec3.jpg" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Scalable AI Infrastructure &amp; MLOps</h5>
                                            <p class="mt-4" style="font-size:14px">Enable AI innovation at scale by deploying modern development environments and
                                            operational workflows for model lifecycle management.</p>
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
                <h2 style="color: #2D087A;">Why Choose SmiloData for Generative AI Solutions?</h2>
            </div><!-- End Section Title -->
             <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/dec1.jpg" class="w-100 rounded" />
                            <div class="content py-4 ">
                                <h4>Tailored AI Models</h4>
                                <p style="font-size:14px;"> Trained on your domain-specific data for hyper-relevant results</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec2.jpg" class="w-100 rounded"/>
                            <div class="content py-4">
                                <h4>Plug-and-Play Compatibility</h4>
                                <p style="font-size:14px;">With leading platforms like ServiceNow, Jira, Zendesk, Freshdesk, and more. </p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/dec3.jpg" class="w-100 rounded"/>
                            <div class="content py-4">
                                <h4>Future-Proof Frameworks</h4>
                                <p style="font-size:14px;">Using Azure and Databricks for scalable cloud-native deployment.</p>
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
                                    <h6 class="fw-bold mt-4">AI Assistant for Smart Banking</h6>
                                    <p class="mt-4 mb-4 ">Designed a conversational AI bot for a mid-sized bank, reducing support call volume by 60% and improving resolution time for FAQs to under 30 seconds.</p>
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
                                    <h6 class="fw-bold mt-4">AI Forecasting for Consumer Electronics</h6>
                                    <p class="mt-4 mb-4 ">Used AI to model and predict seasonal sales for a retailer, reducing overstock by 35% and optimizing supply chain performance across regions.</p>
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
                                    <h6 class="fw-bold mt-4">AI-Driven Personal Learning Paths</h6>
                                    <p class="mt-4 mb-4 ">Helped an ed-tech company increase content engagement by 40% using AI-based learner behavior tracking and personalized content suggestions.</p>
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
                                        What is Generative AI and how is it different from traditional AI?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Generative AI creates new content—like text, images, or code—using advanced models such as large language models (LLMs). Unlike traditional AI that only analyzes or predicts, Gen AI produces entirely new, human-like outputs.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        How can my business benefit from Generative AI?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Gen AI can automate content creation, generate insights, power intelligent chatbots, and improve customer experiences. Whether you're in healthcare, retail, or finance, we tailor AI solutions to drive real business value.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Is Generative AI secure and reliable for enterprise use?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. At SmiloData, we implement strict data privacy protocols, ethical model training, and robust monitoring. We also offer on-premise or secure cloud deployments based on your compliance needs.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Can you build a custom AI solution specific to my industry?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. Whether it’s automating a workflow or embedding intelligent features into your CRM or ERP, we ensure seamless integration with minimal disruption.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        How long does it take to implement a Gen AI solution?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Can you build a custom AI solution specific to my industry?.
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