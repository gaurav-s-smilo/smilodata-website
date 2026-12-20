<?php
require_once(__DIR__ . '/config.php');

// print_r($GLOBALS['_GET']);
// exit;
if(strlen($GLOBALS['_GET']['v1']))
{
    $head = $GLOBALS['_GET']['v1'];
    $title = str_replace("+"," ",$head);
    $title1 = str_replace(" ","_",$title);
    // echo $title;
    // echo $title1;
    // exit;

}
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

        <img src="<?= ASSET_URL;?>img/about-banner.png" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Services</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= ucwords($title) ;?></li>
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-5 py-5">
                    <h2><?= ucwords($title) ;?></h2>
                    <h3> The Intelligent side Of Any business Today.</h3>
                    <p class="mt-md-3 mt-5">Embark on the journey of product evolution with a data strategy driven by excellence</p>
                    
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->


    <section class="section list_data">
        <div class="container">
            
            
            <?php if($title1 == 'data_engineering')
            {?>
                    <div class="text-center section-title" >
                        <h2 class="">Easing the way to data Management</h2>
                        <p>We specialize in building modern, enterprise-grade data architectures—engineered for
                        scale, speed, and reliability.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Seamless Data Integration at SmiloData</h2>
                                <p>we specialize in unifying data from diverse sources to create a single, reliable view.
                                Using robust techniques like ETL (Extract, Transform, Load), automated data
                                pipelines, and scalable data lakes, we ensure seamless access to clean,
                                consistent, and timely data. This empowers organizations to make data-driven
                                decisions with confidence, boosting operational efficiency and accuracy across all
                                functions.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Big Data, Bigger Possibilities</h2>
                                <p>Today’s data doesn’t come in small packages. As data volumes grow exponentially,
                                we build systems designed to handle complexity at scale. Leveraging modern cloud-
                                native technologies and distributed computing, we don’t just store big data—we make
                                it usable. From real-time analytics to deep insights, our solutions turn massive
                                datasets into actionable intelligence that drives smarter business decisions.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Cloud Solutions Built to Scale</h2>
                                <p>In a world where data never stops growing, cloud platforms like Microsoft Azure give
                                us the power to stay ahead. Our cloud-based solutions offer scalable storage, high-
                                performance computing, and the flexibility to adapt as needs evolve. Whether it’s
                                handling massive data workloads or enabling seamless collaboration, the cloud is
                                how we move faster, smarter, and more efficiently.</p>
                            </div>
                        </div>
                    </div>
                <?php
            }
            if($title1 == 'data_analytics')
            {
                ?>
                    <div class="text-center section-title" >
                        <h2 class="">Easing the way to data Management</h2>
                        <p>Data is only as valuable as the insights it reveals. Our data analytics solutions
                        uncover patterns, trends, and opportunities hidden in your data helping you make
                        smarter, faster decisions. From dashboards to predictive models, we transform raw
                        numbers into clear, actionable intelligence that drives real business impact.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Descriptive Analytics</h2>
                                <p>Understand what happened and where you stand. Descriptive analytics summarizes
                                historical data to highlight trends, patterns, and key metrics—offering a clear
                                snapshot of past performance and current conditions.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Diagnostic Analytics</h2>
                                <p>Go beyond the surface to uncover the &quot;why.&quot; Diagnostic analytics explores
                                relationships and root causes within your data, helping identify what’s driving
                                outcomes and providing valuable context for smarter decisions.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Predictive Analytics</h2>
                                <p>Anticipate what’s next. Predictive analytics leverages historical data, machine
                                learning, and statistical models to forecast future outcomes—empowering proactive
                                planning, risk management, and strategic foresight</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Prescriptive Analytics</h2>
                                <p>AMove from insight to action. Prescriptive analytics applies advanced algorithms and
                                decision models to suggest optimal next steps—helping you fine-tune strategies,
                                minimize risk, and achieve better outcomes with confidence.</p>
                            </div>
                        </div>
                    </div>


                <?php
            }
            if($title1 == 'data_management')
            {
                ?>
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

                <?php
            }
            if($title1 == 'business_intelligence')
            {
                ?>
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

                <?php
            }
            if($title1 == 'machine_learning')
            {
                ?>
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
                                After training, the model can accurately predict outcomes for new, unseen data.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Unsupervised Learning</h2>
                                <p>Reinforcement learning trains an agent to make decisions by interacting with an
                                environment.
                                The agent learns by receiving rewards or penalties based on its actions.
                                Over time, it improves its strategy to maximize long-term rewards.
                                This method is commonly used in robotics, gaming, and autonomous systems.</p>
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
                                This approach improves accuracy while reducing the cost of data labeling.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Reinforcement Learning</h2>
                                <p>Reinforcement learning trains an agent to make decisions by interacting with an
                                environment.
                                The agent learns by receiving rewards or penalties based on its actions.
                                Over time, it improves its strategy to maximize long-term rewards.
                                This method is commonly used in robotics, gaming, and autonomous systems.</p>
                            </div>
                        </div>
                        
                    </div>

            <?php
            }
            if($title1 == 'artificial_intelligence')
            {
                ?>
                    <div class="text-center section-title" >
                        <h2 class="">What Power AI can do for you?</h2>
                        <p>we harness the power of Artificial Intelligence to help businesses unlock smarter, faster, and
                        more efficient decision-making.</p>
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Natural Language Processing (NLP)</h2>
                                <p>Natural Language Processing focuses on enabling machines to understand, interpret, and
                                generate human language.
                                It powers intelligent systems that can analyze text, understand sentiment, respond to voice
                                commands, and automate communication.
                                Applications of NLP include chatbots, virtual assistants, language translation, and intelligent
                                document processing.
                                We integrate advanced NLP tools to help businesses streamline communication and
                                enhance customer interactions.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Computer Vision</h2>
                                <p>Computer Vision allows machines to interpret and understand visual data such as images
                                and videos.
                                Using deep learning techniques, systems can detect objects, recognize faces, track
                                movements, and extract insights from visual content.
                                Industries like retail, healthcare, manufacturing, and real estate leverage computer vision for
                                automation and quality control.
                                SmiloData builds custom vision-based solutions to bring visual intelligence into your
                                operations.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Expert Systems</h2>
                                <p>Expert Systems are AI applications that emulate the decision-making abilities of a human
                                expert.
                                They use a knowledge base and set of rules to analyze information and offer
                                recommendations or solutions.
                                Common in areas like medical diagnosis, financial advising, and troubleshooting systems,
                                these tools deliver consistent and reliable outputs.
                                SmiloData designs expert systems that embed your domain knowledge into intelligent,
                                scalable applications</p>
                            </div>
                        </div>
                        
                    </div>


                <?php
            } if($title1 == 'data_science')
            {
                ?>
                    <div class="text-center section-title" >
                        <h2 class="">What Power Data Science can do for you?</h2>
                        
                    </div>
                    <div class="row my-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Data Exploration &amp; Analysis</h2>
                                <p>Before insights can emerge, data needs to be understood. Our exploration and analysis
                                service dives deep into your data, applying statistical methods and visualizations to uncover
                                hidden patterns, correlations, and trends that drive decision-making and strategic planning.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4"  >
                                <h2 class="h4" style="height:80px;">Model Development &amp; Deployment</h2>
                                <p>Data science is only valuable when it delivers real-world results. We build custom models
                                tailored to your business objectives, ensuring they are seamlessly integrated into your
                                existing workflows. Whether it&#39;s for prediction, classification, or optimization, our models are
                                designed for impact and deployed to drive measurable improvements.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4  rounded-4" >
                                <h2 class="h4" style="height:80px;">Predictive Insights &amp; Forecasting</h2>
                                <p>Looking forward is key to staying ahead. Using advanced predictive analytics and machine
                                learning, we forecast future trends, behaviors, and opportunities. From sales predictions to
                                market trends, our models provide foresight that enables proactive business strategies and
                                risk management.</p>
                            </div>
                        </div>
                        
                    </div>

                <?php
            }?>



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

                    <?php if($title1 == 'data_engineering')
                    {?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Cloud-Native Data Platform Architecture</h5>
                                            <p class="mt-4 " style="font-size:14px">Lay the foundation for a scalable, high-performance data ecosystem by adopting
                                            cloud-first technologies and modular design patterns.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Real-Time and Batch Data Pipelines</h5>
                                            <p class="mt-4 " style="font-size:14px">Support operational excellence by enabling both real-time and scheduled data
                                            processing capabilities within a unified architecture. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;"> Enterprise Data Integration</h5>
                                            <p class="mt-4" style="font-size:14px">Create a connected data ecosystem by bringing together siloed systems,
                                            streamlining data movement, and ensuring consistent data availability.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>

                        <?php
                    }
                    if($title1 == 'data_analytics')
                    {
                        ?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Business Transformation</h5>
                                            <p class="mt-4 " style="font-size:14px">At SmiloData Consulting, we empower enterprises to become data-first organizations. Our Business Transformation services are designed to integrate Data & Analytics (D&A) into your core operations, moving beyond siloed initiatives to enterprise-wide intelligence. We begin with a detailed Data Maturity Assessment, evaluating governance, technology, data culture, and usage across departments.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 ">
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Data Modernization</h5>
                                            <p class="mt-4 " style="font-size:14px">Legacy data platforms and slow data processing can stall innovation. We help you move toward a future-proof, scalable data architecture by implementing modern cloud-native technologies like Azure, Databricks, and Delta Lake. Our approach is rooted in the Data Mesh and Medallion Architecture principles, ensuring federated governance and self-service </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;"> AI Consulting</h5>
                                            <p class="mt-4" style="font-size:14px">Harness the power of Artificial Intelligence with clarity and control. SmiloData helps
                                            organizations democratize AI by identifying high-impact opportunities, ensuring
                                            responsible deployment, and building ML systems that are scalable, explainable, and
                                            business-aligned..</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide ">
                                    <div class="testimonial_card d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Analytics Consulting</h5>
                                            <p class="mt-4" style="font-size:14px">Modern analytics is about moving from hindsight to foresight. Our Analytics Consulting services unlock real-time, predictive, and prescriptive insights by building custom dashboards, data models, and visualizations that empower business users.</p>
                                        </div>
                                    </div>
                                </div>


                                <!-- Slide -->
                                <div class="swiper-slide pt-md-0 pt-5 ">
                                    <div class="testimonial_card mt-md-0 pt-md-0  pt-5 mt-5 d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;">
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Cloud Optimization Service</h5>
                                            <p class="mt-4" style="font-size:14px">Cloud is not just about scalability—it’s about cost efficiency, performance, and future readiness. Our Cloud Optimization services are designed to minimize waste, optimize resources, and align your cloud infrastructure with evolving business needs.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>



                        <?php
                    }
                    if($title1 == 'data_management')
                    {
                        ?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Metadata Management &amp; Data Lineage</h5>
                                            <p class="mt-4" style="font-size:14px">Visualize and trace data movement across systems to improve transparency, trust,
                                            and auditability.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>


                        <?php
                    }
                    if($title1 == 'business_intelligence')
                    {
                        ?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Executive Dashboard Development</h5>
                                            <p class="mt-4 " style="font-size:14px">Equip leadership with real-time, high-level insights to steer strategy and performance. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Embedded Analytics Solutions</h5>
                                            <p class="mt-4" style="font-size:14px">Put insights where users need them by embedding live dashboards into business
                                            workflows and applications.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>


                        <?php
                    }
                    if($title1 == 'machine_learning')
                    {
                        ?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Model Monitoring &amp; Drift Detection</h5>
                                            <p class="mt-4" style="font-size:14px">Ensure long-term model performance and adaptability by detecting changes in data
                                            patterns and retraining as needed.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>

                    <?php
                    }
                    if($title1 == 'artificial_intelligence')
                    {
                        ?>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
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
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Ethical and Explainable AI</h5>
                                            <p class="mt-4 " style="font-size:14px">Drive adoption and accountability by ensuring </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide -->
                                <div class="swiper-slide  ">
                                    <div class="testimonial_card  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                                        <div class="card p-3 rounded-4 border-0 w-100" style="height:300px;" >
                                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Scalable AI Infrastructure &amp; MLOps</h5>
                                            <p class="mt-4" style="font-size:14px">Enable AI innovation at scale by deploying modern development environments and
                                            operational workflows for model lifecycle management.</p>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="swiper-pagination mt-5"></div>
                        </div>

                        <?php
                    }
                    ?>

                       
                      


              

            </div>
        </div>
       
       
    </section>

   
     
    <!-- <div class="container"> 
        <div class="card-wrapper" style="margin-top: -26rem;">
            
                <div class="row">
                  
                    <div class="col-md-3">
                        <div class="card p-3 rounded-4 border-0" style="min-height:430px;">
                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Business Transformation</h5>
                            <p class="mt-4 mb-5" style="font-size:14px">At SmiloData Consulting, we empower enterprises to become data-first organizations. Our Business Transformation services are designed to integrate Data & Analytics (D&A) into your core operations, moving beyond siloed initiatives to enterprise-wide intelligence. We begin with a detailed Data Maturity Assessment, evaluating governance, technology, data culture, and usage across departments.</p>
                        </div>
                    </div>

                   
                    <div class="col-md-3">
                        <div class="card p-3 rounded-4 border-0" style="min-height:430px;">
                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Data Modernization</h5>
                            <p class="mt-4 mb-5 " style="font-size:14px">Legacy data platforms and slow data processing can stall innovation. We help you move toward a future-proof, scalable data architecture by implementing modern cloud-native technologies like Azure, Databricks, and Delta Lake. Our approach is rooted in the Data Mesh and Medallion Architecture principles, ensuring federated governance and self-service </p>
                        </div>
                    </div>


                  
                    <div class="col-md-3">
                        <div class="card p-3 rounded-4 border-0" style="min-height:430px;">
                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;"> AI and Analytics Consulting</h5>
                            <p class="mt-4 mb-5" style="font-size:14px">Harness the power of Artificial Intelligence with clarity and control. SmiloData helps organizations democratize AI by identifying high-impact opportunities, ensuring responsible deployment, and building ML systems that are scalable, explainable, and business-aligned.</p>
                        </div>
                    </div>

                      
                        <div class="col-md-3">
                        <div class="card p-3 rounded-4 border-0" style="min-height:430px;">
                            <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                            <h5 class="fw-bold mt-3 text-dark" style="height: 40px;">Cloud Optimization Service</h5>
                            <p class="mt-4 mb-5" style="font-size:14px">Cloud is not just about scalability—it’s about cost efficiency, performance, and future readiness. Our Cloud Optimization services are designed to minimize waste, optimize resources, and align your cloud infrastructure with evolving business needs.</p>
                        </div>
                    </div>

                </div>
            
        </div>
    </div> -->







    
  
    <section  class="section-choice section">

      <div class="container ">

          <!-- Section Title -->
          <div class=" section-title text-center" >
                <h2 style="color: #2D087A;">Why Choose SmiloData</h2>
            </div><!-- End Section Title -->


            <?php if($title1 == 'data_engineering')
            {?>
                <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Build Scalable Data Pipelines</h4>
                                <p style="font-size:14px;">Design and automate pipelines that streamline data ingestion, transformation,
                                and delivery across diverse platforms.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Enable Real-time &amp; Batch Processing</h4>
                                <p style="font-size:14px;">Support hybrid workloads with real-time streaming and traditional batch
                                processing for maximum flexibility.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Optimize for Performance &amp; Cost</h4>
                                <p style="font-size:14px;">Implement cloud-native architectures to improve performance, reduce latency,
                                and control infrastructure costs.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>       


                <?php
            }
            if($title1 == 'data_analytics')
            {
                ?>
                <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Amplify Value with Scalable Architectures</h4>
                                <p style="font-size:14px;">By implementing a resilient data mesh architecture and modernizing your data infrastructure, we help you drive scalability, enhance data accessibility, and unlock greater business value across the enterprise.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Optimize Costs with Intelligent Cloud and Data Solutions</h4>
                                <p style="font-size:14px;">We design cost-efficient architectures using tools like Azure Advisor, auto-scaling strategies, and intelligent workload distribution. Our approach reduces infrastructure overhead while maximizing performance and ROI.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Monetize your data with AI-powered insights</h4>
                                <p style="font-size:14px;">Leverage advanced analytics and AI/ML models to turn raw data into actionable insights, create new revenue streams, streamline operations, and gain a sustainable competitive edge..</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>     


                <?php
            }
            if($title1 == 'data_management')
            {
                ?>
                <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Data Governance &amp; Compliance</h4>
                                <p style="font-size:14px;">Implement strong governance frameworks to maintain data integrity, security,
                                and regulatory compliance.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Master Data Management (MDM)</h4>
                                <p style="font-size:14px;">Unify critical data domains to establish a trusted single source of truth across
                                your organization.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Metadata &amp; Lineage Tracking</h4>
                                <p style="font-size:14px;">Gain full visibility into data flow and transformations to improve trust and audit
                                readiness.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>       

                <?php
            }
            if($title1 == 'business_intelligence')
            {
                ?>
                 <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Data Visualization &amp; Dashboards</h4>
                                <p style="font-size:14px;">Turn raw data into compelling visuals and interactive dashboards for fast,
                                clear insights.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Self-Service Analytics</h4>
                                <p style="font-size:14px;">Empower business users to explore and analyze data independently with
                                intuitive BI tools.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>KPI Tracking &amp; Performance Monitoring</h4>
                                <p style="font-size:14px;">Track strategic metrics in real time to guide decisions, measure impact, and
                                optimize performance.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>   

                <?php
            }
            if($title1 == 'machine_learning')
            {
                ?>
                 <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Predictive Analytics</h4>
                                <p style="font-size:14px;">Forecast trends and future behavior using advanced algorithms trained on
                                historical data.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Model Development &amp; Deployment</h4>
                                <p style="font-size:14px;">Build, train, and deploy scalable models integrated with business applications
                                for real-time insights.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Continuous Model Improvement</h4>
                                <p style="font-size:14px;">Ensure model accuracy with ongoing evaluation, retraining, and performance
                                tuning.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>   

            <?php
            }
            if($title1 == 'artificial_intelligence')
            {
                ?>
                 <div class="row g-5 ">

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Intelligent Automation</h4>
                                <p style="font-size:14px;">Streamline repetitive workflows by embedding AI-driven automation into core
                                business functions.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Smart Decision-Making Systems</h4>
                                <p style="font-size:14px;">Leverage AI to build systems that adapt dynamically to new information,
                                driving smarter outcomes.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-4 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Personalized Customer Experiences</h4>
                                <p style="font-size:14px;">Deliver tailored interactions through AI models that understand user behavior,
                                context, and preferences.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>   


                <?php
            } if($title1 == 'data_science')
            {
                ?>
                  <div class="row g-5 ">

                    <div class="col-xl-3 col-md-6 mb-2" >
                        <div class="feature-box ">
                            <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4 ">
                                <h4>Data-Driven Insights</h4>
                                <p style="font-size:14px;">Unlock valuable insights by applying advanced statistical analysis and
                                machine learning techniques, transforming raw data into actionable business
                                intelligence.</p>

                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Predictive Modeling</h4>
                                <p style="font-size:14px;">Leverage the power of predictive analytics to forecast trends, identify
                                opportunities, and make data-backed decisions that drive business growth.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Custom Data Solutions</h4>
                                <p style="font-size:14px;">Develop tailored data models and solutions that meet the specific needs of
                                your organization, enabling you to optimize processes and improve
                                performance.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6 mb-2" >
                        <div class="feature-box ">
                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                            <div class="content py-4">
                                <h4>Real-Time Analytics</h4>
                                <p style="font-size:14px;">Utilize real-time data processing to gain instant insights, helping you respond
                                quickly to market changes and customer needs.</p>

                            
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->


                </div>   

                <?php
            }?>

           
        </div>

    </section>


    <section  class="section-offer section">

        <div class="container ">

            <!-- Section Title -->
            <div class=" section-title text-center" >
                <h2 style="color: #2D087A;">Explore our other data and analytics offerings</h2>
            </div><!-- End Section Title -->

            <div class="row g-5 ">

                <div class="col-xl-4 col-md-6 mb-2" >
                    <div class="feature-box position-relative">
                        <div class="decor-lines6"><img src="<?= ASSET_URL;?>img/small-img4.png"></div>
                        <img src="<?= ASSET_URL;?>img/service_icon/icon-3.png" class="" style="width:68px;height:68px;"/>
                        <div class="content pt-4 ">
                            <h4>Data engineering</h4>
                            <p style="font-size:14px;">Design and automate pipelines that streamline data ingestion, transformation,
                            and delivery across diverse platforms.</p>
                            <div class="position-absolute" style="right:16px;left:16px;bottom:20px;">
                                <div class="d-flex justify-content-between align-items-center  ">
                                    <p class="fw-medium " style="font-size:14px;color: #5628B4;font-weight:500">Explore data engineering</p>
                                    <a href="<?= SITE_URL;?>services+data+engineering/" class="circle-icon1 position-relative">→</a>
                                </div>
                            </div>
                          

                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-2" >
                    <div class="feature-box position-relative">
                        <div class="decor-lines6"><img src="<?= ASSET_URL;?>img/small-img4.png"></div>
                        <img src="<?= ASSET_URL;?>img/service_icon/icon-1.png" class="" style="width:68px;height:68px;"/>
                        <div class="content pt-4 ">
                            <h4>Data science</h4>
                            <p style="font-size:14px;">Unlock valuable insights by applying advanced statistical analysis and machine learning techniques, transforming raw data into actionable business intelligence.</p>
                            <div class="position-absolute" style="right:16px;left:16px;bottom:20px;">
                                <div class="d-flex justify-content-between align-items-center  ">
                                    <p class="fw-medium " style="font-size:14px;color: #5628B4;font-weight:500">Explore data science</p>
                                    <a href="<?= SITE_URL;?>services+data+science/" class="circle-icon1 position-relative">→</a>
                                </div>
                            </div>
                          

                        </div>
                    </div>
                </div><!-- End Feature Borx-->

                <div class="col-xl-4 col-md-6 mb-2" >
                    <div class="feature-box position-relative">
                        <div class="decor-lines6"><img src="<?= ASSET_URL;?>img/small-img4.png"></div>
                        <img src="<?= ASSET_URL;?>img/service_icon/icon-2.png" class="" style="width:68px;height:68px;"/>
                        <div class="content pt-4 ">
                            <h4>Artificial Intelligence</h4>
                            <p style="font-size:14px;">Streamline repetitive workflows by embedding AI-driven automation into core
                            business functions.</p>
                            <div class="position-absolute" style="right:16px;left:16px;bottom:20px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="fw-medium " style="font-size:14px;color: #5628B4;font-weight:500">Explore Artificial Intelligence</p>
                                    <a href="<?= SITE_URL;?>services+artificial+intelligence/" class="circle-icon1 position-relative">→</a>
                                </div>
                            </div>

                        </div>
                    </div>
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
                    <?php if($title1 == 'data_analytics')
                    {?>
                        <div class="card-container d-flex flex-row gap-3 pb-3">

                            <!-- Card 1 -->
                            <div class="scroll-card">
                                <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                <div class="position-relative pt-2">
                                    <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                    <h6 class="fw-bold mt-4">Real Estate Intelligence Platform for Large Landholding Firm</h6>
                                    <p class="mt-4 mb-4 ">Enabled real-time decision-making and investor trust by integrating GIS, legal, and ownership data into a unified land intelligence platform—boosting deal closure speed by 40% across 500+ acres.</p>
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
                                    <h6 class="fw-bold mt-4">AI-Powered Ticket Automation for Enterprise IT </h6>
                                    <p class="mt-4 mb-4 ">Deployed an agentic AI chatbot that resolved 70% of service desk tickets autonomously, reducing response times and freeing up human agents for high-priority issues.</p>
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
                                    <h6 class="fw-bold mt-4">Data-Driven Oil &amp; Gas Operations</h6>
                                    <p class="mt-4 mb-4 ">Implemented a data fabric across upstream and downstream units, delivering predictive maintenance and real-time asset tracking—leading to a 30% drop in unplanned downtime.</p>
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
                        <?php
                    }
                    if($title1 == 'data_engineering')
                    {
                        ?>
                        <div class="card-container d-flex flex-row gap-3 pb-3">

                            <!-- Card 1 -->
                            <div class="scroll-card">
                                <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                <div class="position-relative pt-2">
                                    <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                    <h6 class="fw-bold mt-4">Cloud-Native Pipeline Overhaul for FinTech</h6>
                                    <p class="mt-4 mb-4 ">A fast-growing FinTech firm boosted data throughput 5x by transitioning from legacy batch jobs to Azure-native pipelines, reducing latency and enabling near real-time dashboards.</p>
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
                                    <h6 class="fw-bold mt-4">Real-Time Healthcare Data Integration </h6>
                                    <p class="mt-4 mb-4 ">We built a streaming architecture for a hospital network to integrate patient data across facilities, reducing reporting lag by 70% and supporting faster clinical decisions.</p>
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
                                    <h6 class="fw-bold mt-4">Retail Data Lakehouse Transformation</h6>
                                    <p class="mt-4 mb-4 ">We unified siloed systems for a national retailer into a centralized lakehouse using Delta Lake on Databricks, enabling faster analytics and cleaner reporting.</p>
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

                         <?php
                    }
                    if($title1 == 'machine_learning')
                    {
                        ?>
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
                         <?php
                    }
                    if($title1 == 'artificial_intelligence')
                    {
                        ?>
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
                         <?php
                    }
                    if($title1 == 'data_management')
                    {
                        ?>
                             <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Master Data Management for FMCG</h6>
                                        <p class="mt-4 mb-4 ">Centralized product and supplier records for a consumer goods enterprise, reducing  data redundancy by 95% and improving supply chain accuracy.</p>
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
                                        <h6 class="fw-bold mt-4">HIPAA-Compliant Data Governance</h6>
                                        <p class="mt-4 mb-4 ">Created a compliant data governance framework for a healthcare firm, improving data traceability and security across systems.</p>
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
                                        <h6 class="fw-bold mt-4">Enterprise Metadata Repository for IT</h6>
                                        <p class="mt-4 mb-4 ">SDesigned an organization-wide data catalog that improved metadata visibility and asset discoverability across departments.</p>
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
                    <?php
                    }
                    if($title1 == 'business_intelligence')
                    {
                        ?>
                         <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Logistics KPI Dashboards in Power BI</h6>
                                        <p class="mt-4 mb-4 ">Transformed daily operations with real-time dashboards for a global logistics firm,cutting reporting time by 70% and improving route optimization.</p>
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
                                        <h6 class="fw-bold mt-4">Self-Service BI in Manufacturing</h6>
                                        <p class="mt-4 mb-4 ">Empowered 500+ employees at an auto manufacturer with drag-and-drop analytics, eliminating delays in accessing operational metrics.</p>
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
                                        <h6 class="fw-bold mt-4">C-Level Decision Intelligence for SaaS</h6>
                                        <p class="mt-4 mb-4 ">Built leadership dashboards with executive-level KPIs for a SaaS firm, helping the team make faster strategic calls and track real-time targets.</p>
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
                        <?php
                    }
                    if($title1 == 'data_science')
                    {
                    
                         ?>
                        <div class="card-container d-flex flex-row gap-3 pb-3">

                            <!-- Card 1 -->
                            <div class="scroll-card">
                                <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                <div class="position-relative pt-2">
                                    <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                    <h6 class="fw-bold mt-4">Customer Churn Prediction for Telecom Provider</h6>
                                    <p class="mt-4 mb-4 ">Implemented a predictive churn model for a telecom company, identifying at-risk customers with 85% accuracy. By proactively targeting these customers with retention campaigns, the company reduced churn rates by 15%, improving overallcustomer loyalty.</p>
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
                                    <h6 class="fw-bold mt-4">Real-Time Fraud Detection for Financial Institution</h6>
                                    <p class="mt-4 mb-4 ">Developed a real-time fraud detection system for a financial institution, utilizing machine learning models to identify suspicious transactions instantly. This solution reduced fraudulent activity by 40%, saving the company millions in potential losses.</p>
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
                                    <h6 class="fw-bold mt-4">Product Recommendation Engine for E-Commerce Platform</h6>
                                    <p class="mt-4 mb-4 ">Built a personalized recommendation system for an e-commerce company, increasing average order value by 25%. By analyzing customer behavior and preferences, the system delivered tailored product suggestions, significantly improving the shopping experience and driving sales.</p>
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
                        <?php
                    }
                        ?>
                </div>
            </div>
        </div>

       
       
    </section>
     


    <!-- Clients Section -->
    <section id="clients" class="clients section">
          <!-- Section Title -->
          <div class="container section-title text-center" >
              <h2 >Testimonials</h2>
          </div><!-- End Section Title -->

          <div class="container">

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
              <div class="swiper-wrapper align-items-center">
                
                <!-- Slide -->
                <div class="swiper-slide pt-md-0 pt-5">
                  <div class="testimonial_card mt-md-0 pt-md-0  pt-5 mt-5 d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                  <div class="card border-0 card-0">
                        <div class=" profile ">
                            <div class="text-center">
                                <img src="<?= ASSET_URL;?>img/testimonial1.png" class="img-fluid profile-pic">
                            </div>
                            
                        </div>
                       <div class="content">
                         <h3>SmiloData has been a game-changer for our business</h3>
                         <p class="mt-4">Working with SmiloData has been a game-changer for our business. Their expertise in developing intelligent customer insights helped us deeply understand our audience, refine our strategies, and optimize our sales funnel. As a result, we saw a significant improvement in our sales conversion rates. Their data-driven approach and seamless execution made all the difference. Highly recommend SmiloData to any business looking to leverage data for growth..</p>

                         <h6 class="author mt-2">Deuan Shane</h6>
                         <p>VP Product @ Esnnco</p>
                       </div>
                        
                       
                    </div>
                    </div>
                </div>

                 <!-- Slide -->
                 <div class="swiper-slide pt-md-0 pt-5">
                  <div class="testimonial_card mt-md-0 pt-md-0  pt-5 mt-5  d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                  <div class="card border-0 card-0">
                        <div class=" profile ">
                            <div class="text-center">
                                <img src="<?= ASSET_URL;?>img/testimonial1.png" class="img-fluid profile-pic">
                            </div>
                            
                        </div>
                       <div class="content">
                         <h3>SmiloData has been a game-changer for our business</h3>
                         <p class="mt-4">Working with SmiloData has been a game-changer for our business. Their expertise in developing intelligent customer insights helped us deeply understand our audience, refine our strategies, and optimize our sales funnel. As a result, we saw a significant improvement in our sales conversion rates. Their data-driven approach and seamless execution made all the difference. Highly recommend SmiloData to any business looking to leverage data for growth..</p>

                         <h6 class="author mt-2">Deuan Shane</h6>
                         <p>VP Product @ Esnnco</p>
                       </div>
                        
                       
                    </div>
                    </div>
                </div>

                 <!-- Slide -->
                 <div class="swiper-slide pt-md-0 pt-5 ">
                  <div class="testimonial_card mt-md-0 pt-md-0  pt-5 mt-5   d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-4 " >
                  <div class="card border-0 card-0">
                        <div class=" profile ">
                            <div class="text-center">
                                <img src="<?= ASSET_URL;?>img/testimonial1.png" class="img-fluid profile-pic">
                            </div>
                            
                        </div>
                       <div class="content">
                         <h3>SmiloData has been a game-changer for our business</h3>
                         <p class="mt-4">Working with SmiloData has been a game-changer for our business. Their expertise in developing intelligent customer insights helped us deeply understand our audience, refine our strategies, and optimize our sales funnel. As a result, we saw a significant improvement in our sales conversion rates. Their data-driven approach and seamless execution made all the difference. Highly recommend SmiloData to any business looking to leverage data for growth..</p>

                         <h6 class="author mt-2">Deuan Shane</h6>
                         <p>VP Product @ Esnnco</p>
                       </div>
                        
                       
                    </div>
                    </div>
                </div>
                
              
                

            
              </div>
              <div class="swiper-pagination"></div>
            </div>

          </div>

    </section><!-- /Clients Section -->



    <section class="section">
        <div class="container"> 
           
            <div class=" section-title text-center" >
                <h2 >Insights and perspectives</h2>
            </div>
            <div class="card-wrapper" style=" margin-top: 0rem;">
                <div class="container">
                    <div class="card-container d-flex flex-row gap-3 pb-3">
                        <!-- Card 1 -->
                       
                        <div class="scroll-card1">
                            <img src="<?= ASSET_URL;?>img/services-2.png" class="w-100">
                            <div class="content py-4">
                                <h6>Blog</h6>
                                <h4>3 key components of a data analytics strategy for internal data monetization</h4>

                                <a href="" class="arrow-circle mt-3"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="scroll-card1">
                            <img src="<?= ASSET_URL;?>img/services-2.png" class="w-100">
                            <div class="content py-4">
                                <h6>Blog</h6>
                                <h4>3 key components of a data analytics strategy for internal data monetization</h4>

                                <a href="" class="arrow-circle mt-3"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 3 -->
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

                    <?php if($title1 == 'data_analytics')
                    {?>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        How do you approach data analytics?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We help organizations uncover actionable insights through advanced reporting, KPI
                                    tracking, trend analysis, and predictive modeling—tailored to your goals.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        What tools do you use for analytics and reporting?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We specialize in Power BI, Tableau, and Looker, backed by centralized, scalable
                                    data models built on platforms like Azure and Snowflake.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Can you create role-specific dashboards for teams?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. We customize dashboards for leadership, finance, operations, marketing, and
                                    more—so every team has the insights they need.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Do you enable self-service analytics?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Definitely. We empower your teams to explore data independently through governed
                                    data sets and intuitive visual tools.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        How do you align analytics with business goals?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We work closely with stakeholders to define success metrics, and we build analytics that directly tie back to your company’s objectives and ROI.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php
                    }
                    if($title1 == 'data_engineering')
                    {
                        ?>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        What does your team offer in data engineering?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We design and build scalable, cloud-native data pipelines that power real-time and batch analytics. Our experts use tools like Databricks, Delta Lake, and Azure Data Factory to turn raw data into reliable insights.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        How do you ensure data pipeline reliability?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We follow structured frameworks like the Medallion Architecture (Bronze, Silver, Gold layers), ensuring clean, high-quality data flows with built-in validation, monitoring, and recovery mechanisms.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Do you support both real-time and batch data processing?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. We architect hybrid solutions that handle streaming and batch data
                                    seamlessly—so your business can react in real time or analyze trends over time.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Can you help with modernizing legacy ETL systems?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Absolutely. We migrate outdated ETL processes to high-performance, cloud-native
                                    platforms that are easier to maintain and scale with your business.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        Which technologies do you typically work with?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Our data engineering stack includes Azure Synapse, Databricks, Delta Lake, Apache
                                    Spark, and cloud-native storage and compute solutions.
                                    </div>
                                </div>
                            </div>
                        </div>
                      

                         <?php
                    }
                    if($title1 == 'machine_learning')
                    {
                        ?>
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
                        
                         <?php
                    }
                    if($title1 == 'artificial_intelligence')
                    {
                        ?>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        What kind of AI solutions do you provide?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We build AI tools for automation, predictive insights, natural language processing
                                    (NLP), and intelligent assistants—all customized to your business use cases.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        What is the Agentic AI Chatbot, and how does it help?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Our Agentic AI Chatbot automates ticketing, support, and internal workflows using intelligent decision-making. It integrates with tools like Jira, ServiceNow, and Zendesk—reducing support time and freeing up your team.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        How do you ensure AI solutions are ethical and responsible?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We follow best practices in ethical AI, using fairness checks, model explainability,
                                    and bias detection to build trustworthy systems.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Can AI be integrated into our current tech stack?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes. Whether it’s automating a workflow or embedding intelligent features into your
                                    CRM or ERP, we ensure seamless integration with minimal disruption.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        Do you use OpenAI or other large language models (LLMs)?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    We regularly integrate OpenAI’s models to power chatbots, content summarization,
                                    code generation, and more—designed with safety and scalability in mind.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                         <?php
                    }
                    if($title1 == 'data_management')
                    {
                        ?>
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
                            
                    <?php
                    }
                    if($title1 == 'business_intelligence')
                    {
                        ?>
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
                       
                        <?php
                    }
                    if($title1 == 'data_science')
                    {
                    
                         ?>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        What exactly is Data Science and how can it benefit my business?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Data Science involves analyzing large sets of data using advanced algorithms, statistics, and machine learning techniques to uncover patterns and trends. Byleveraging Data Science, you can make informed, data-driven decisions, predict future trends, automate processes, and ultimately improve operational efficiency and customer satisfaction in your business.
                                    </div>
                                </div>
                            </div>

                            <!-- Repeat as needed -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        How do I integrate Data Science into my existing business processes?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Integrating Data Science into your business is all about identifying key areas where data-driven insights can add value. This can include improving decision-making, optimizing operations, or personalizing customer experiences. A tailored Data Science solution can be built around your existing systems, ensuring smooth integration and measurable impact on your workflows.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Can Data Science help me develop machine learning models for my business?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Yes, Data Science can definitely help you develop machine learning models that fit your business needs. These models can help predict trends, classify data, or recommend products. Whether you&#39;re looking to automate tasks, improve customer targeting, or forecast demand, machine learning models can make those processes more efficient and scalable.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        What industries can benefit from Data Science solutions?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Data Science can be applied across numerous industries, including Healthcare, Retail, E-commerce, Real Estate, Banking &amp; Finance, and Manufacturing. Regardless of your industry, Data Science helps solve complex problems, enhance customer engagement, and drive operational efficiencies through better data analysis and decision-making.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive">
                                        How is data privacy and security managed in Data Science projects?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    Data privacy and security are critical in any Data Science project. We ensure that all data used is protected through encryption, secure data storage, and strict adherence to privacy regulations such as GDPR. We prioritize protecting your business and customer data, ensuring that all solutions are built with robust security measures in place.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingsix">
                                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsesix">
                                        What results should I expect from implementing Data Science in my business?
                                    </button>
                                </h2>
                                <div id="collapsesix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                    By implementing Data Science, you can expect improved decision-making, enhanced operational efficiency, and a more personalized customer experience. Data-driven insights will allow you to forecast trends, optimize processes, and gain a deeper understanding of your customers, ultimately leading to increased growth and profitability for your business.
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                        <?php
                    }
                        ?>





                      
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



    <section class="contact-section" style="background: linear-gradient(141deg, #2D087A 67.63%, #7336F1 101.38%);">
        <div class="container d-flex justify-content-center text-center">
            <div class="w-md-85 ">
                <div class="row g-0 ">
                    <div class="col-md-5">
                        <div class="contact-image">
                            <img src="<?= ASSET_URL;?>img/contact.png" class="w-100"/>
                            <div class="overly"><h5>Need To Know More</h5></div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-card">
                            <h2 class="form-heading">Let’s Connect</h2>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Your Name" />
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Your Email Address" />
                                </div>
                                <div class="mb-3">
                                    <input type="tel" class="form-control" placeholder="Contact number" />
                                </div>
                                <div class="mb-3">
                                    <select class="form-select">
                                        <option selected disabled>Select your interest</option>
                                        <option>UI/UX Design</option>
                                        <option>Development</option>
                                        <option>Marketing</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <textarea class="form-control" rows="4" placeholder="Message for us..."></textarea>
                                </div>
                                <div class="text-center"><button type="submit" class="btn btn-submit text-center">Submit</button></div>
                                
                            </form>
                        </div>
                    </div>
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