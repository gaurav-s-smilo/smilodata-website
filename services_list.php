<?php
require_once(__DIR__ . '/config.php');
$nav_title = "services";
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
    <section id="hero" class="hero section text-md-start text-center hero-banner" style="max-height:60vh">

        <img src="<?= ASSET_URL;?>img/services-banner.png" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item active"><a href="<?= SITE_URL.'services/';?>">Services</a></li>
                    
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-6 py-5">
                    <h2> Our Services </h2>
                    <h3>Empowering your team with data-driven insights for smarter decisions.</h3>
                   
                    
                </div>
            </div>
        </div>
       
    </section><!-- /Hero Section -->


    
  <!-- Features Cards Section -->
    <section  class="specilaisation section pt-5" id="services">

      <div class="container ">

          <!-- Section Title -->
          <div class=" section-title text-center" >
                <h2 style="color: #2D087A!important;">What We Do ?</h2>
            </div><!-- End Section Title -->

        <div class="row g-5 d-md-flex d-none">

        <div class="col-xl-4 col-md-6 mb-3" >
            <a href="<?= SITE_URL;?>services/generative-and-agentic-ai/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special7.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Generative & Agentic A.I</h4>
                    <p>We help businesses harness Generative AI to automate work, improve customer experiences, and accelerate innovation.</p>
 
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
            <a href="<?= SITE_URL;?>services/data-analysis/"> <div class="feature-box p-2 ">
                <img src="<?= ASSET_URL;?>img/new/special2.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Data Analytics</h4>
                    <p>Data is only as valuable as the insights it reveals. Our data analytics solutions uncover patterns, trends, and opportunities hidden in your data helping you make smarter, faster decisions. </p>
                    
                </div>  
            </div></a>
          </div><!-- End Feature Borx-->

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
             <a href="<?= SITE_URL;?>services/business-intelligence/"><div class="feature-box p-2">
                <img src="<?= ASSET_URL;?>img/new/special4.png" class="w-100"/>
                 <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                    <h4>Business Intelligence</h4>
                    <p>We use Power BI to turn scattered data into sharp, visual stories that guide real decisions. It’s not just business intelligence—it’s clarity on demand.</p>

                     
                </div>
            </div></a>
          </div><!-- End Feature Borx-->

         

          <div class="col-xl-4 col-md-6 mb-3" >
                <a href="<?= SITE_URL;?>services/data-science/"><div class="feature-box p-2">
                    <img src="<?= ASSET_URL;?>img/new/ds.png" class="w-100"/>
                     <div class="content py-4 px-4" style="background: rgba(255,255,255,0)!important">
                        <h4>Data Science</h4>
                        <p>Before insights can emerge, data needs to be understood. Our exploration and analysis
                            service dives deep into your data, applying statistical methods and visualizations to uncover
                            hidden patterns, correlations, and trends that drive decision-making and strategic planning.</p>
 
                    </div>
                </div></a>
            </div><!-- End Feature Borx-->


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




    <section class="section my-tabs" style="padding-top:80px; discply:block;">
        <div class="container" style="display:block;">
            <div class="section-title text-center" >
                <h2 >Moving Along the Industry</h2>
            </div>
            <div class="tabordion">

            <div id="section8" class="tabs_switch">
                    <input type="radio" name="sections" id="option8" checked>
                    <label for="option8">Generative and Agentic AI</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Generative and Agentic AI</h4>
                       <ul>
                            <li><strong>Faster Resolutions, Lower Costs </strong> Cut response times and reduce ticket backlogs with automated workflows that act in seconds, not hours.</li>
                            <li><strong>Enhanced Agent Productivity</strong> Free your teams from repetitive tasks and let them focus on complex issues where human empathy is key</li>
                            <li><strong>Improved SLA Performance & User Satisfaction</strong> Consistent, accurate responses lead to higher service level compliance and improved customer experience.</li>
                            <li><strong>Scalable and Secure AI Integration </strong> Designed for modern enterprises, our solutions scale effortlessly across departments and platforms, maintaining compliance and data integrity.</li>

                       </ul>
                    </article>
                </div>


            <div id="section5" class="tabs_switch">
                    <input type="radio" name="sections" id="option5">
                    <label for="option5">Artificial Intelligence (AI)</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Artificial Intelligence (AI)</h4>
                       <ul>
                            <li><strong>Simulates human-like intelligence </strong> to perform tasks such as reasoning, learning, and perception.</li>
                            <li><strong>Automates complex processes </strong> in areas like customer service, supply chain, and finance.</li>
                            <li><strong>Powers intelligent applications</strong> like virtual assistants, chatbots, and autonomous systems.</li>
                            <li><strong>Enables contextual understanding </strong> for natural language, images, and behavioral patterns.</li>

                       </ul>
                    </article>
                </div>

                <div id="section6" class="tabs_switch">
                    <input type="radio" name="sections" id="option6">
                    <label for="option6">Machine Learning (ML)</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Machine Learning (ML)</h4>
                            <ul>
                                <li><strong>Uses algorithms to learn from historical data </strong> and improve automatically over time.</li>
                                <li><strong>Builds models for predictions, recommendations, and classifications </strong> without hardcoded rules.</li>
                                <li><strong>Supports use cases like fraud detection, churn prediction, and demand forecasting.</strong></li>
                                <li><strong>Continuously improves model performance </strong> through retraining and fine-tuning on new data.</li>

                            </ul>
                    </article>
                </div>


                <div id="section7" class="tabs_switch">
                    <input type="radio" name="sections" id="option7">
                    <label for="option7">Data Science </label>
                    <article class="mt-2">
                        <h4 class="mb-5">Data Science </h4>
                        <ul>
                            <li>Applies statistical analysis, machine learning, and algorithms to extract actionable insights from large datasets.</li>
                            <li>Transforms raw data into structured formats suitable for modeling, prediction, and analysis.</li>
                            <li>Develops predictive models, identifies trends, and uncovers hidden patterns using both supervised and unsupervised learning techniques.</li>
                            <li>Uses advanced visualization tools to present findings and support data-driven decision-making across business units.</li>
                            <li>Leverages AI and deep learning to enhance decision-making in areas like natural language processing, computer vision, and recommendation systems.</li>

                        </ul>
                    </article>
                </div>


                <div id="section1 " class="tabs_switch">
                    <input type="radio" name="sections" id="option1" >
                   
                    <label for="option1">Data Engineering</label>
                  
                    <article class="mt-2">
                        <div class="decor-lines4"><img src="<?= ASSET_URL;?>img/small-img3.png"></div>
                        <h4  class="mb-5">Data Engineering</h4>
                        <!-- <p class="mt-5" style="color: #221F1F;font-size:16px;">
                            The process of gathering and combining data from various sources, cleaning and formatting it to
                            make it usable.
                            Includes real-time data streaming, APIs, and system integrations.
                        </p> -->
                        <ul>
                            <li><strong>Builds and maintains scalable data pipelines</strong> to collect, process, and deliver data efficiently.</li>
                            <li><strong>Integrates data from diverse sources </strong>such as databases, APIs, cloud services, and third-party platforms.</li>
                            <li><strong>Supports both real-time and batch processing </strong>to meet different business needs and latency requirements.</li>
                            <li><strong>Enables reliable data flow </strong> across the organization for analytics, reporting, and AI/ML use cases.</li>
                          
                        </ul>
                    </article>
                </div>
                <div id="section2" class="tabs_switch">
                    <input type="radio" name="sections" id="option2">
                    <label for="option2">Data Management</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Data Management</h4>
                        <ul>
                            <li><strong>Manages structured and unstructured data</strong> across various storage systems like data lakes and warehouses.</li>
                            <li><strong>Implements governance policies </strong> for data integrity, ownership, and accountability.</li>
                            <li><strong>Ensures data security and privacy </strong> through encryption, access controls, and compliance (e.g., GDPR, HIPAA).</li>
                            <li><strong>Supports metadata management and data cataloging </strong> to enhance discoverability and usability.</li>
                        </ul>
                       
                    </article>
                </div>
                <div id="section3" class="tabs_switch">
                    <input type="radio" name="sections" id="option3">
                    <label for="option3">Data Analytics</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Data Analytics</h4>
                      <ul>
                        <li><strong>Analyzes data to generate insights </strong> that support decision-making at operational and strategic levels.</li>
                        <li><strong>Identifies trends, correlations, and anomalies  </strong> using statistical and machine-driven techniques.</li>
                        <li><strong>Delivers self-service analytics </strong> through tools like Power BI, Tableau, or Looker.</li>
                        <li><strong>Enables performance tracking  </strong> through dashboards, KPIs, and custom reports.</li>
                      </ul>

                    </article>
                </div>
                <div id="section4" class="tabs_switch">
                    <input type="radio" name="sections" id="option4">
                    <label for="option4">Business Intelligence (BI)</label>
                    <article class="mt-2">
                        <h4 class="mb-5">Business Intelligence (BI)</h4>
                       <ul>
                            <li><strong>Creates interactive dashboards and visual reports </strong> to present data in a user-friendly manner.</li>
                            <li><strong>Visualizes key business metrics </strong>  to help organizations monitor performance and goals.</li>
                            <li><strong>Drives informed decision-making </strong>  by combining historical and real-time data views.</li>
                            <li><strong>Improves collaboration across departments </strong> by sharing consistent, reliable data insights.</li>
                          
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
                    <h2>Transform Your Business<br> with Data-Driven<br> Decisions</h2>
                    </div>
                    <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                    <a href="<?= SITE_URL.'contact-us/'; ?>" class="btn-white mt-3 " style="margin-let: 40px;" >Contact Us</a>
                    </div>
                </div>
                <div class="decor-lines5"><img src="http://smilodata.com/assets/img/small-img.png"></div>
                </div>

            </div>
       
        </div>

    </section>

    



    <!-- <section class="section">
        <div class="container"> 
           
            <div class=" section-title text-center" >
                <h2 >News and Updates</h2>
            </div>
            <div class="card-wrapper" style=" margin-top: 0rem;">
                <div class="container">
                    <div class="card-container d-flex flex-row gap-3 pb-3">
                       
                       
                        <div class="scroll-card1">
                            <img src="<?= ASSET_URL;?>img/services-2.png" class="w-100">
                            <div class="content py-4">
                                <h6>Blog</h6>
                                <h4>3 key components of a data analytics strategy for internal data monetization</h4>

                                <a href="" class="arrow-circle mt-3"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>

                        
                        <div class="scroll-card1">
                            <img src="<?= ASSET_URL;?>img/services-2.png" class="w-100">
                            <div class="content py-4">
                                <h6>Blog</h6>
                                <h4>3 key components of a data analytics strategy for internal data monetization</h4>

                                <a href="" class="arrow-circle mt-3"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>

                        
                        <div class="scroll-card1">
                            <img src="<?= ASSET_URL;?>img/services-2.png" class="w-100">
                            <div class="content py-4">
                                <h6>Blog</h6>
                                <h4>3 key components of a data analytics strategy for internal data monetization</h4>

                                <a href="" class="arrow-circle mt-3"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

       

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
                                        Why should we choose SmiloData over other consulting firms?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    SmiloData combines deep technical expertise with industry-specific knowledge to deliver tailored data solutions. We prioritize direct engagement, fast execution, and scalable architecture—ensuring high value with a personalized touch.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        Do you provide end-to-end data solutions?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes, we offer comprehensive services—from data strategy and architecture to implementation, monitoring, and support. Whether you need help with data ingestion, storage, analytics, or AI/ML, we cover the full data lifecycle.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        What is the Azure Medallion Architecture and how does it benefit us?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        The Azure Medallion Architecture is a modern data engineering framework we use to organize data into Bronze (raw), Silver (refined), and Gold (business-ready) layers. This structured approach ensures data clarity, quality, and performance at every stage.

                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                         Can you integrate with our existing tools and platforms?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Absolutely. Our team is skilled at integrating with existing systems like CRMs, ERPs, on-premise databases, cloud platforms, and third-party APIs—ensuring a smooth transition without disrupting your current operations.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                         How do you support clients after project delivery?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We provide ongoing support, monitoring, and optimization services. Whether you need help maintaining pipelines, improving performance, or retraining ML models, we’re just a call away.
                                    </div>
                                </div>
                            </div>


                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingsix">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsesix">
                                        What size of companies do you work with?
                                    </button>
                                </h2>
                                <div id="collapsesix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We work with startups, mid-sized companies, and large enterprises. Our flexible, scalable approach allows us to meet the unique demands of any organization, regardless of size or maturity in data adoption.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-4">
                        <img src="<?= ASSET_URL;?>img/services-3.png" alt=" Image"
                            class="img-fluid faq-image w-100 d-md-block d-none">
                    </div>
                </div>
            </div>
        </div>
    </section>






 
    <?php require_once(__DIR__ .'/plugins/home_footer_caller.php'); ?>
   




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