<?php
require_once(__DIR__ . '/config.php');
$nav_title = "industries";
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
    <section id="hero" class="hero section text-md-start text-center hero-banner" style="max-height:60vh;">

        <img src="<?= ASSET_URL;?>img/industry-1.png" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                 <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item active"><a href="<?= SITE_URL.'industries/';?>">Industries</a></li>
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-6 py-5">
                    <h2> Transforming Industries </h2>
                    <h3> Empowering your team with data-driven insights for smarter decisions.</h3>
                   
                    
                </div>
            </div>
        </div>
       
    </section><!-- /Hero Section -->


    <!-- Clients Section -->
    <section id="clients" class="clients section">
          <!-- Section Title -->
          <div class="container section-title text-center" >
              <h2 >How is the Data Contributing ?</h2>
          </div><!-- End Section Title -->

          <div class="container">

            <div class="swiper init-swiper rounded-4" style="background: #F2ECFF;">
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
                      "slidesPerView": 1,
                      "spaceBetween": 80
                    },
                    "992": {
                      "slidesPerView": 1,
                      "spaceBetween": 120
                    }
                  }
                }
              </script>
            <div class="swiper-wrapper align-items-center" >
                
                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
            
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Healthcare</h3>
                                    <h2 class="head-title" style="color: #2D087A;font-size:64px;">85%</h2>
                                    <h4>of healthcare organizations leverage data analytics to enhance patient care</h4>
                                    <p>
                                    Hospitals and clinics use data to predict disease outbreaks, personalize treatment plans, and optimize hospital operations. For example, predictive analytics helps identify high-risk patients and intervene early to prevent critical health events.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/healthcare.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>

                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
            
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Oil and Gas</h3>
                                <h2 class="head-title" style="color: #2D087A;font-size:64px;">78%</h2>
                                    <h4>of oil and gas companies utilize data to boost operational efficiency and safety</h4>
                                    <p>
                                    Data analytics helps in predictive maintenance of equipment, optimizing drilling operations, and reducing environmental risks. Companies use seismic data and real- time sensor data to make informed exploration and production decisions.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/oil.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>

          
                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
            
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Automobile</h3>
                                <h2 class="head-title" style="color: #2D087A;font-size:64px;">72%</h2>
                                    <h4>of automobile companies apply analytics to improve vehicle design and
                                    performance</h4>
                                    <p>
                                    From connected car data to user feedback, companies are designing safer, more efficient vehicles. Brands like Tesla use real-time driving data to push over-the-air updates and enhance features dynamically.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/automobile.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>


                 <!-- Slide -->
                 <div class="swiper-slide pt-md-0 pt-5">
            
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Automotive Manufacturing</h3>
                                <h2 class="head-title" style="color: #2D087A;font-size:64px;">80%</h2>
                                    <h4>of manufacturers use data to improve production efficiency and reduce
                                    downtime</h4>
                                    <p>
                                    By analyzing data from sensors, robotics, and supply chains, companies minimize defects and streamline workflows. Predictive analytics ensures timely maintenance, reducing unexpected halts in production lines.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/automotive.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>

                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
        
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Real Estate</h3>
                                <h2 class="head-title" style="color: #2D087A;font-size:64px;">68%</h2>
                                    <h4>of real estate businesses rely on data analytics for market trends and
                                    investment decisions</h4>
                                    <p>
                                    Data helps agents and developers assess property values, forecast market trends, and identify lucrative investment zones. Location intelligence and demographic data guide development projects with higher ROI.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/realestate.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>

                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
        
                    <div class="data_wrapper">
                        <div class="row align-items-center g-5">
                        
                            <!-- Left Image -->
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-3 text-center text-md-start">
                                    <h3>Information Technology</h3>
                                <h2 class="head-title" style="color: #2D087A;font-size:64px;">90%</h2>
                                    <h4>of IT companies harness data to innovate and scale solutions faster</h4>
                                    <p>
                                    Data drives smarter product development, incident response, and customer support. IT giants use analytics to monitor app performance, detect threats early, and customize user experiences with AI-driven insights.
                                    </p>
                                    
                                </div>
                            </div>
                        
                            <!-- Right Text -->
                        
                            <div class="col-md-6">
                                <img src="<?= ASSET_URL;?>img/industry/informationtech.png" class="img-fluid" alt="Custom Services Image">
                            </div>
                            

                        </div>
                    </div>

                </div>
              
              
                

            
            </div>
              <div class="swiper-pagination"></div>
            </div>

          </div>

    </section><!-- /Clients Section -->

    <section  class="section_across section">

      <div class="container ">

          <!-- Section Title -->
          <div class=" section-title text-center" >
                <h2 >Equiped Across The Industry</h2>
            </div><!-- End Section Title -->

            <div class="row gx-5 gy-3 ">

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id1.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Information Technology</p>
                            <!-- <a href="<?= SITE_URL;?>industry+information+technology/" class="circle-icon1 position-relative"><i class="bi bi-arrow-right"></i></a> -->
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->


                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id2.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Banking and Finance</p>
                            
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id3.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Retail &amp; E-commerce</p>
                             
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id4.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Healthcare</p>
                             
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id5.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Automobile</p>
                             
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id6.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Tourism</p>
                             
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                
                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id7.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Automotive Manufacturing</p>
                            
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id8.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Real Estate</p>
                            
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-3" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id9.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Education</p>
                             
                        </div>
                    </div>
                </div><!-- End Feature Borx-->


                <div class="col-xl-4 col-md-6 mb-1" >
                    <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/industry/id10.jpg" class="w-100"/>
                        <div class="content pt-4 d-flex justify-content-between ">
                            <p class="text-dark fw-bold m-auto">Oil &amp; Gas</p>
                            
                            
                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                


            </div>       

        </div>

    </section>



    <section class="section py-5" style="background: #F2ECFF;">
        <div class="container">
            <div class="row align-items-center g-5">
            
                <!-- Left Image -->
                <div class="col-md-5">
                    <img src="<?= ASSET_URL;?>img/services-1.png" class="img-fluid" alt="Custom Services Image" />
                </div>
                
                <!-- Right Text -->
                <div class="col-md-7">
                    <div class="d-flex flex-column gap-3 text-center text-md-start">
                    <h2 class="head-title" style="color: #2D087A;">
                        Custom Services Built for Personalized Needs
                    </h2>
                    <p>
                        Our core values are centered around the success of our clients and partners, which allows us to remain scalable and flexible in delivering data services. This is our passion. We continuously evolve and innovate to meet the unique needs of each organization or team. Share your requirements with us, and we’ll build the solution together.
                    </p>
                    <div class="d-flex justify-content-center justify-content-md-start">
                        <a href="<?= SITE_URL; ?>contact-us/" class=" btn-blue w-50 w-md-50">Contact Us</a>
                    </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="section my-tabs">
        <div class="container">
            <div class=" section-title text-center" >
                <h2 >Services for Industries</h2>
            </div>
            <div class="tabordion">
                <div id="section1 " class="tabs_switch">
                    <input type="radio" name="sections" id="option1" checked>
                   
                    <label for="option1">Healthcare</label>
                  
                    <article class="mt-2">
                        <div class="decor-lines4"><img src="<?= ASSET_URL;?>img/small-img3.png"></div>
                        <h4>Healthcare</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Data-driven healthcare systems are transforming patient care, operations, and diagnostics. With the rise of wearables, telemedicine, and EHRs, healthcare providers rely on data engineering to ensure secure, scalable, and actionable insights.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Integration of Electronic Health Records (EHR) across platforms</li>
                            <li>Real-time patient monitoring using IoT-enabled medical devices</li>
                            <li>Predictive analytics for early disease detection and readmission risks</li>
                            <li>Medical imaging data handling and diagnostics assistance using AI</li>
                            <li>HIPAA-compliant cloud data storage and encryption</li>
                            <li>HIPAA-compliant cloud data storage and encryption</li>
                            <li>Data pipeline automation for hospital operations and scheduling</li>
                        </ul>
                    </article>
                </div>
                <div id="section2" class="tabs_switch">
                    <input type="radio" name="sections" id="option2">
                    <label for="option2">Tourism</label>
                    <article class="mt-2">
                        <h4>Tourism</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Tourism companies utilize real-time insights to optimize traveler experiences, forecast seasonal trends, and improve service personalization through data from booking platforms, social media, and mobile apps.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Customer journey and behavior analytics from multi-channel sources</li>
                            <li>Dynamic travel package pricing using demand prediction models</li>
                            <li>Real-time inventory management of flights, hotels, and tours</li>
                            <li>Sentiment analysis from reviews and feedback for service improvement</li>
                            <li>Geo-location-based recommendation engines</li>
                            <li>Tourism pattern modeling for resource planning and route optimization</li>
                            <li>CRM integration and traveler segmentation analytics</li>
                        </ul>


                    </article>
                </div>
                <div id="section3" class="tabs_switch">
                    <input type="radio" name="sections" id="option3">
                    <label for="option3">Automobile</label>
                    <article class="mt-2">
                        <h4>Automobile</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        With smart and connected cars, the automobile industry is powered by telemetry data, software-driven performance updates, and real-time safety alerts to enhance vehicle intelligence and user safety.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Data ingestion from sensors and in-vehicle systems</li>
                            <li>Advanced driver-assistance systems (ADAS) data analysis</li>
                            <li>Predictive maintenance alerts and diagnostics</li>
                            <li>OTA (Over-the-Air) software update management</li>
                            <li>Navigation system data syncing and optimization</li>
                            <li>Vehicle usage analytics for product improvement</li>
                            <li>Real-time driver behavior tracking and crash detection</li>
                        </ul>

                    </article>
                </div>
                <div id="section4" class="tabs_switch">
                    <input type="radio" name="sections" id="option4">
                    <label for="option4">Automotive Manufacturing</label>
                    <article class="mt-2">
                        <h4>Automotive Manufacturing</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Data engineering in automotive manufacturing enables smart factories, efficient
                        workflows, and defect reduction through IoT, robotics, and ML-powered systems.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>IoT-based sensor integration across assembly lines</li>
                            <li>Robotic Process Automation (RPA) data management</li>
                            <li>Predictive analytics for machine maintenance</li>
                            <li>Production quality and defect analytics</li>
                            <li>Real-time operational dashboards and KPIs tracking</li>
                            <li>Supply chain optimization through integrated data pipelines</li>
                            <li>Simulation and modeling of manufacturing processes</li>

                        </ul>

                    </article>
                </div>

                <div id="section5" class="tabs_switch">
                    <input type="radio" name="sections" id="option5">
                    <label for="option5">Real Estate</label>
                    <article class="mt-2">
                        <h4>Data Security and Privacy</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Real estate companies use data to make smarter investment decisions, price properties accurately, and understand buyer behavior, improving ROI and operational efficiency.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Property market trend and pricing analytics</li>
                            <li>Geo-spatial data processing for location intelligence</li>
                            <li>Buyer behavior tracking across digital channels</li>
                            <li>Real-time property availability updates and alert systems</li>
                            <li>CRM data synchronization and lead scoring models</li>
                            <li>Data visualization for investment proposal reports</li>
                            <li>Construction project analytics and milestone tracking</li>
                        </ul>
                    </article>
                </div>

                <div id="section6" class="tabs_switch">
                    <input type="radio" name="sections" id="option6">
                    <label for="option6">Information Technology</label>
                    <article class="mt-2">
                        <h4>Information Technology</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        The IT industry thrives on real-time performance metrics, security intelligence, and application efficiency. Data engineering plays a central role in optimizing infrastructure and user experience.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Application telemetry and performance analytics</li>
                            <li>Cloud-native architecture and data flow automation</li>
                            <li>Log and incident data processing for DevOps pipelines</li>
                            <li>Real-time anomaly detection and threat intelligence</li>
                            <li>API usage and latency tracking</li>
                            <li>Usage-based billing system data integration</li>
                            <li>Centralized dashboarding for service monitoring</li>
                        </ul>

                    </article>
                </div>


                <div id="section7" class="tabs_switch">
                    <input type="radio" name="sections" id="option7">
                    <label for="option7">Banking and Finance</label>
                    <article class="mt-2">
                        <h4>Banking and Finance</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Banks and financial institutions manage massive volumes of sensitive data requiring precision, regulation, and real-time responsiveness to meet customer and compliance demands.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Transactional data pipelines for core banking systems</li>
                            <li>Anti-fraud systems powered by behavioral analytics</li>
                            <li>Credit scoring using real-time financial profiling</li>
                            <li>Risk modeling and investment analytics platforms</li>
                            <li>Regulatory reporting automation (Basel, GDPR, etc.)</li>
                            <li>Blockchain-based data handling and encryption</li>
                            <li>Market data feeds and high-frequency trading analytics</li>
                        </ul>
                    </article>
                </div>


                <div id="section8" class="tabs_switch">
                    <input type="radio" name="sections" id="option8">
                    <label for="option8">Retail &amp; E-commerce</label>
                    <article class="mt-2">
                        <h4>Retail &amp; E-commerce</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Retailers use data to understand customer preferences, optimize inventory, and personalize marketing. E-commerce platforms depend on real-time insights to stay competitive.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Personalized product recommendations using user behavior data</li>
                            <li>Inventory demand forecasting and replenishment automation</li>
                            <li>Dynamic pricing engines based on competitor and market data</li>
                            <li>Omnichannel analytics for unified customer views</li>
                            <li>Real-time order status and delivery tracking systems</li>
                            <li>Cart abandonment and churn prediction models</li>
                            <li>Sentiment analysis from reviews and social mentions</li>
                        </ul>

                    </article>
                </div>

                <div id="section9" class="tabs_switch">
                    <input type="radio" name="sections" id="option9">
                    <label for="option9">Education</label>
                    <article class="mt-2">
                        <h4>Education</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        Data engineering enables educational institutions to deliver personalized learning experiences, optimize curriculums, and improve student engagement through insights from LMS and EdTech platforms.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Student performance data modeling and trend tracking</li>
                            <li>Real-time attendance and engagement analytics</li>
                            <li>Adaptive learning platforms integration</li>
                            <li>Curriculum effectiveness and content optimization</li>
                            <li>Secure storage of academic records</li>
                            <li>AI-powered chatbots for student assistance</li>
                            <li>Test result aggregation and report generation</li>
                        </ul>
                    </article>
                </div>

                <div id="section10" class="tabs_switch">
                    <input type="radio" name="sections" id="option10">
                    <label for="option10">Oil &amp; Gas</label>
                    <article class="mt-2">
                        <h4>Oil &amp; Gas</h4>
                        <p class="mt-5" style="color: #221F1F;font-size:16px;">
                        The oil and gas industry relies on data for exploration, drilling, production, and distribution. Efficient data handling helps minimize operational costs and environmental risks.
                        </p>
                        <h5>Services Offered:</h5>
                        <ul>
                            <li>Real-time monitoring of drilling operations using IoT</li>
                            <li>Seismic data processing and analysis</li>
                            <li>Predictive maintenance of rigs and equipment</li>
                            <li>Pipeline and reservoir data modeling</li>
                            <li>Environmental compliance data automation</li>
                            <li>Field workforce data synchronization</li>
                            <li>Energy consumption and efficiency optimization dashboards</li>
                        </ul>
                    </article>
                </div>

               
            </div>
        </div>
    </section>


    <section class="call-to-action-2 section dark-background">

        <div class="container">
            <div class="d-flex justify-content-center align-items-center text-md-start text-center">
                <div class="connect-section1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                    <h2>Start Today, Transform<br> Future with Data-Driven <br>Decisions</h2>
                    </div>
                    <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                    <a href="<?= SITE_URL;?>contact-us/" class="btn connect-btn w-75 w-sm-100">Contact Us</a>
                    </div>
                </div>
                <div class="decor-lines5"><img src="<?= ASSET_URL;?>img/small-img.png"></div>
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
                                        How does SmiloData tailor solutions for different industries?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Every industry faces unique challenges—and we get that. Our team takes the time to understand your specific business goals, operational workflows, and data ecosystem. We then design a custom solution that fits your industry, whether it’s streamlining production in manufacturing or improving patient outcomes in healthcare.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        Which industries do you work with?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    SmiloData supports a wide range of industries including Healthcare, Tourism, Automotive, Automotive Manufacturing, Real Estate, Information Technology, Banking &amp; Finance, Retail &amp; E-commerce, Education, and Oil &amp; Gas. Don’t see your industry listed? Let’s talk—we’re always ready to explore new sectors
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Can your solutions integrate with our existing systems?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. We build flexible, scalable solutions that integrate with most existing platforms—ERP, CRM, legacy systems, third-party APIs, and cloud environments. Our goal is to enhance what you already use, not replace it.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        How do you ensure data privacy and regulatory compliance?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Security is at the core of everything we build. We adhere to major compliance frameworks like HIPAA, GDPR, and SOC 2. Our solutions include robust encryption, secure access controls, audit trails, and monitoring to protect sensitive data—especially in highly regulated industries.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        Do you offer real-time analytics and insights?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Definitely. We specialize in building real-time data pipelines that deliver up-to-the-minute dashboards, alerts, and insights. From live production metrics to instant sales performance tracking, we make sure your team always has the data it needs—right when it matters.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingsix">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsesix">
                                        How long does implementation typically take?
                                    </button>
                                </h2>
                                <div id="collapsesix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Timelines vary depending on the scope and complexity of your project, but most of our clients begin seeing real results within 6 to 8 weeks. We follow a phased rollout—starting with discovery and planning, followed by data integration, development, and go-live.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingseven">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseseven">
                                        Do you provide ongoing support and training?
                                    </button>
                                </h2>
                                <div id="collapseseven" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. We offer hands-on training, documentation, and continuous support after deployment. Our team stays connected to ensure your solution performs optimally—and your team feels confident using it.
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


<section class="section">
      <div class="container">
        <div class="d-flex justify-content-center align-items-center">
            <div class="connect-section">
              <div class="row align-items-center">
                <div class="col-md-8">
                  <h2>Need to know more,<br>Let’s Connect</h2>
                </div>
                <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                  <a href="<?= SITE_URL.'contact-us/'; ?>" class="btn-white mt-3 " style="margin-let: 40px;" >Contact Us</a>
                </div>
              </div>
              <div class="decor-lines"><img src="<?= ASSET_URL;?>img/small-img.png" /></div>
            </div>

        </div>
       
      </div>
    </section>


  </main>

  <?php 
        require_once(__DIR__ . '/plugins/footer.php');
        require_once(__DIR__ . '/plugins/script.php');
    ?>




<script>
    document.querySelectorAll('.tabordion label').forEach(label => {
        label.addEventListener('click', function(e) {
            e.preventDefault();
            const inputId = this.getAttribute('for');
            const input = document.getElementById(inputId);
            if (input) {
                input.checked = true;
            }
        });
    });
</script>


</body>

</html>