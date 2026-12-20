<?php
require_once(__DIR__ . '/config.php');

// print_r($GLOBALS['_GET']);

if(strlen($GLOBALS['_GET']['v1']))
{
    $head = $GLOBALS['_GET']['v1'];
    $title = str_replace("+"," ",$head);
    $title1 = str_replace(" ","_",$title);
    // echo $title;
    // echo $title1;
    // exit;

    // echo $title;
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
    <section id="hero" class="hero section text-md-start text-center hero-banner">

        <img src="<?= ASSET_URL;?>img/industry-banner.png" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="<?= SITE_URL;?>industries/">Industries</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title;?></li>
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-6 py-5">
                    <h2><?= ucwords($title);?> </h2>
                    <h3> Embark on the journey of product evolution with a data strategy driven by excellence</h3>
                   
                    
                </div>
            </div>
        </div>
       
    </section><!-- /Hero Section -->


    <section  class=" section" style="background: #F2ECFF;">
        <div class="container" >

                    <?php if($title1 == 'healthcare')
                    {?>
                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Global Healthcare Provider – Empowering Smarter, Faster Healthcare Operations</h2>
                            <p class="text-dark " style="font-size: 18px;">A global healthcare provider partnered with us to address critical operational inefficiencies and improve service delivery across a complex ecosystem. With a need to manage diverse client requirements, optimize resource utilization, and ensure compliance, the provider required a scalable and intelligent solution.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Designed and implemented <strong> customizable products </strong>that enabled healthcare service providers to optimize staffing, equipment, and response workflows.</li>
                                    <li>Delivered a <strong> 360° operational view </strong> through a centralized portal, giving real-time
                                    visibility across departments and geographies.</li>
                                    <li>Supported <strong> 30+ end customers </strong> with varying needs, ensuring tailored configurations
                                    without sacrificing standardization.</li>
                                    <li>Established <strong> centralized governance models </strong> for consistent compliance across regions.</li>
                                    <li> Seamlessly integrated data from <strong> 20+ sources </strong> to enable robust reporting and
                                    automation.</li>
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>Business Impact:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>25% reduction in response time </strong> during the initial triage process, resulting in faster
                                    patient care</li>
                                    <li><strong>Optimized resource usage,</strong> reducing operational costs and improving productivity</li>
                                    <li><strong>Onboarded 10+ new end customers within just 3 months,</strong> accelerating ROI and
                                    expanding reach</li>
                                    
                                
                                </ul>
                            </div>

                        </div>

                        <?php
                    }
                    if($title1 == 'tourism')
                    {
                        ?>
                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Enhancing Travel with Insight-Driven Experiences</h2>
                            <p class="text-dark " style="font-size: 18px;">A regional tourism enterprise approached us to streamline its customer engagement and
                            boost operational efficiency. Their challenges included fragmented booking data, delayed
                            customer feedback loops, and limited personalization capabilities.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Developed a centralized travel management platform integrating booking engines,
                                    customer data, and marketing channels</li>
                                    <li>Applied behavioral analytics to understand travel patterns and predict seasonal
                                    demand</li>
                                    <li>Built multilingual dashboards for operations and partner performance tracking</li>
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>35% increase in bookings</strong> through targeted travel offers and recommendations </li>
                                    <li><strong>Real-time itinerary personalization,</strong> personalization, improving traveler satisfaction</li>
                                    <li><strong>20% reduction in manual operations</strong> through automation</li>
                                    
                                
                                </ul>
                            </div>

                        </div>



                         <?php
                    }
                    if($title1 == 'automobile')
                    {
                        ?>
                         <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Transforming Auto Retail and After-Sales with Real-Time Insights</h2>
                            <p class="text-dark " style="font-size: 18px;">An automotive leader needed to unify its disconnected dealer network and modernize post-
                            sale service using a single source of truth for all vehicle, customer, and inventory data.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li>Built a robust cloud-based data hub for sales, service, inventory, and CRM systems</li>
                                    <li>Enabled predictive maintenance and service scheduling using vehicle telemetry</li>
                                    <li>Created dealer performance analytics to drive KPIs across regions</li>
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li>30% decrease in service-related complaints </li>
                                    <li><strong>Improved visibility across 100+ dealers,</strong> enabling faster decisions</li>
                                    <li><strong>Enhanced customer retention</strong> through automated service reminders</li>
                                    
                                
                                </ul>
                            </div>

                        </div>

                         <?php
                    }
                    if($title1 == 'automotive_manufacturing')
                    {
                        ?>
                         <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Global Manufacturing Client – Enabling Scalable, Cloud-Based Data Modernization</h2>
                            <p class="text-dark " style="font-size: 18px;">A leading global manufacturing company collaborated with us to modernize its legacy
                            infrastructure and empower its teams with centralized, cloud-based data access.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>What We Did:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong> Migrated over 8 TB of data </strong>from on-premises systems to the Azure public cloud, ensuring seamless scalability, security, and availability.</li>
                                    <li><strong> Enabled global teams </strong> by consolidating all users onto a centralized reporting platform, improving visibility and collaboration across locations.</li>
                                    <li>Built a robust, <strong> 30+ end customers </strong> with varying needs, ensuring tailored configurations
                                    without sacrificing standardization.</li>
                                    <li>Established <strong> scalable architecture </strong> fto support future data growth and expansion across different geographies.</li>
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>Improved compliance adherence </strong> with standardized data governance and controls</li>
                                    <li><strong>Increased productivity</strong> through faster access to real-time insights</li>
                                    <li><strong>Reduced time to market</strong> by streamlining data operations and decision-making.</li>
                                    
                                
                                </ul>
                            </div>

                        </div>

                         <?php
                    }
                    if($title1 == 'real_estate')
                    {
                        ?>
                         <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Revolutionizing Land Deals and Investor Confidence with Data Transparency</h2>
                            <p class="text-dark " style="font-size: 18px;">A leading real estate and landholding enterprise was overseeing over 500 acres spread
                            across diverse regions. Despite having a strong land portfolio, the organization struggled
                            with manual deal tracking, limited visibility into historical records, and sluggish sales cycles.
                            In an industry where speed, transparency, and accuracy are paramount,</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Integrated legal documents, GIS mapping, and land ownership history into a
                                    centralized, searchable system</li>
                                    <li>Provided real-time dashboards tracking buyer interest, deal velocity, and project
                                    performance metrics</li>
                                    <li>Automated workflows across sales, marketing, and legal teams, enabling seamless
                                    lead-to-close execution</li>
                                    <li>Implemented secure access controls and audit logs to maintain compliance and data
                                    confidentiality</li>
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li>Successfully managed and tracked 500+ acres with full visibility from inquiry to
                                    transaction</li>
                                    <li>Reduced deal cycles by 40%, thanks to instant access to critical land data and
                                    process automation</li>
                                    <li>Improved investor confidence with transparent, real-time dashboards and
                                    comprehensive project reporting</li>
                                    <li>Enabled faster decision-making and higher closure rates, by empowering sales
                                    teams with actionable insights</li>
                                    
                                
                                </ul>
                            </div>

                        </div>

                    <?php
                    }
                    if($title1 == 'information_technology')
                    {
                        ?>
                         <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Driving Agile Innovation with Unified Cloud Data</h2>
                            <p class="text-dark " style="font-size: 18px;">A fast-scaling IT services provider needed to unify its project data, client reporting, and
                            internal metrics across continents. Legacy tools slowed delivery and insights were siloed.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Migrated legacy systems to a cloud-native architecture (Azure &amp; Databricks)</li>
                                    <li>Built CI/CD-enabled pipelines to automate reporting, alerts, and monitoring</li>
                                    <li>Integrated cross-project KPIs into real-time dashboards for all teams</li>
                                  
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>100% cloud transformation </strong> across development and support ecosystems</li>
                                    <li><strong>50% faster release cycles </strong> and improved stakeholder visibility</li>
                                    <li><strong>30% reduction in incident resolution time </strong> via centralized alerting</li>
                                   
                                    
                                
                                </ul>
                            </div>

                        </div>

                        <?php
                    }
                    if($title1 == 'banking_and_finance')
                    {

                         ?>
                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Automating Compliance and Building Customer Trust with Data-Driven Governance</h2>
                            <p class="text-dark " style="font-size: 18px;">A leading financial institution wanted to modernize its data infrastructure to meet regulatory
                            demands and prevent fraud, while also improving client servicing speed and accuracy.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Integrated AML, KYC, and transaction data into a real-time compliance dashboard</li>
                                    <li>Implemented AI-based fraud detection algorithms for transaction monitoring</li>
                                    <li>Automated audit trail generation with secure access and versioning</li>
                                  
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>60% reduction in compliance risk </strong> with real-time data validation</li>
                                    <li><strong>with real-time data validation </strong> capabilities using machine learning models</li>
                                    <li><strong>75% faster audit readiness, </strong>reducing manual effort</li>
                                   
                                    
                                
                                </ul>
                            </div>

                        </div>

                        <?php
                    }
                    if($title1 == 'retail_and_ecommerce')
                    {

                         ?>
                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Delivering Personalized Shopping Journeys with Data Intelligence</h2>
                            <p class="text-dark " style="font-size: 18px;">A national retail chain wanted to connect its online and in-store experiences, optimize
                            inventory, and boost customer loyalty across channels.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li> Unified shopper data across POS, app, and website to build single customer views</li>
                                    <li>Implemented real-time analytics for stock optimization and campaign performance</li>
                                    <li>Enabled AI-based product recommendations and loyalty tracking</li>
                                  
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong>28% increase in average order value </strong> via personalized offers</li>
                                    <li><strong>35% drop in stockouts</strong> by improving demand forecasting</li>
                                    <li><strong>50% surge in mobile app usage </strong>through real-time engagement</li>
                                   
                                    
                                
                                </ul>
                            </div>

                        </div>

                        <?php
                    }
                     if($title1 == 'education')
                    {
                        ?>

                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Empowering Institutions with Smart Learning Analytics</h2>
                            <p class="text-dark " style="font-size: 18px;">An education provider needed to modernize its learning platform to better understand
                            student engagement, faculty performance, and curriculum effectiveness.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li>Centralized data from LMS, assessments, attendance, and feedback systems</li>
                                    <li>Built predictive models to flag at-risk students early</li>
                                    <li>Delivered role-based dashboards for teachers, admins, and parents</li>
                                  
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong> 45% boost in student participation</strong> through personalized nudges</li>
                                    <li><strong>Enabled interventions for over 1,000 students</strong> across 3 campuses</li>
                                    <li><strong>Data-driven teaching improvements,e </strong>improving academic performance</li>
                                   
                                    
                                
                                </ul>
                            </div>

                        </div>

                        <?php
                    }
                    if($title1 == 'oil_and_gas')
                    {
                         ?>
                        <div class=" section-title text-center justify-content-center" >
                            <h2 class="text-dark">Optimizing Upstream Efficiency and Operational Visibility in Oil &amp; Gas</h2>
                            <p class="text-dark " style="font-size: 18px;">A major oil &amp; gas company operating across upstream and midstream segments was facing
                            growing challenges around data fragmentation, manual reporting delays, and limited
                            operational visibility across sites. With fluctuating market conditions and rising compliance
                            requirements, the organization sought to modernize its data infrastructure to make faster,
                            smarter decisions at scale.</p>
                        
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h3>Our Solution:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li>Unified exploration, drilling, production, and maintenance data into a
                                    centralized platform</li>
                                    <li> Integrated real-time data feeds from IoT sensors and SCADA systems for
                                    equipment monitoring</li>
                                    <li> Built dynamic dashboards and predictive models for well performance,
                                    downtime analysis, and asset utilization</li>
                                  <li>Enabled automated compliance tracking to meet regulatory standards across
                                  geographies</li>
                                   
                                   
                                
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h3>The Results:</h3>
                                <ul class="mt-4 d-flex flex-column gap-3">
                                    <li><strong> Improved decision-making speed by 50% </strong> with live operational insights across rigs
                                    and refineries</li>
                                    <li><strong>Reduced unplanned downtime by 35%</strong> through predictive maintenance analyticss</li>
                                    <li><strong>Increased asset visibility, </strong> visibility, enabling faster resource allocation and reduced OPEX</li>
                                   
                                    <li><strong>Simplified regulatory reporting,</strong> saving hundreds of hours in manual work</li>
                                
                                </ul>
                            </div>

                        </div>
                         <?php
                    }
                         ?>


          
        </div>
        
       
    </section>


    <section  class="highlight-section section" style="    padding: 4rem 1rem 20rem;background: #7336F1;">
        <div class="decor-lines1"><img src="<?= ASSET_URL;?>img/small-img1.png"></div>
        <div class="container" >
            <div class=" section-title" >
                <h2 class="text-white">Leading a data strategy that drives<br> innovation across the enterprise</h2>
                
            
            </div>
        </div>
       
       
    </section>
     <!-- Card Section Overlapping -->
     <div class="container"> 
            <div class="card-wrapper" style="margin-top: -19rem;">


                    <?php if($title1 == 'healthcare')
                    {?>


                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Clinical Data Integration</h5>
                                    <p class="" style="font-size:14px">Connect EHRs, diagnostic systems, and IoT devices to create a unified patient data ecosystem. Improve care coordination with seamless, real-time health data flow.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Predictive Healthcare Analytics</h5>
                                    <p class="" style="font-size:14px">Use AI to anticipate patient risks, improve diagnosis, and reduce hospital readmissions. Transform reactive care into proactive, data-driven healthcare.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;"> HIPAA-Compliant Data Infrastructure</h5>
                                    <p class=" " style="font-size:14px">Build secure, scalable systems that meet HIPAA and regulatory standards.Protect sensitive health information while enabling data access for care teams.</p>
                                </div>
                            </div>

                           

                        </div>
                        <?php
                    }
                    if($title1 == 'tourism')
                    {
                        ?>
                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Customer Behavior Insights</h5>
                                    <p class="" style="font-size:14px">Track traveler preferences, feedback, and search patterns to personalize experiences.
                                    Deliver curated journeys that convert lookers into bookers.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Dynamic Pricing &amp; Forecasting</h5>
                                    <p class="" style="font-size:14px">Analyze seasonal trends and travel demand in real-time to optimize pricing.
                                    Boost revenue with smart, data-informed rate strategies.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;"> Omni-Channel Engagement Analytics</h5>
                                    <p class=" " style="font-size:14px">Monitor traveler engagement across web, social, and mobile platforms.
                                    Refine campaigns based on real-time interaction and booking data.</p>
                                </div>
                            </div>

                           

                        </div>


                         <?php
                    }
                    if($title1 == 'automobile')
                    {
                        ?>
                         <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Connected Vehicle Data</h5>
                                    <p class="" style="font-size:14px">Collect real-time data from vehicle sensors to monitor health and performance.Enable predictive maintenance and improve driver safety.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Sales &amp; Dealership Analytics</h5>
                                    <p class="" style="font-size:14px">Optimize dealership operations with insights on foot traffic, conversion, and service data.
                                    Drive smarter sales decisions with regional and customer segmentation.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;"> R&amp;D Acceleration with AI</h5>
                                    <p class=" " style="font-size:14px">Use machine learning and simulation data to innovate faster.
                                    Reduce development time while improving quality and cost-efficiency.</p>
                                </div>
                            </div>

                           

                        </div>

                         <?php
                    }
                    if($title1 == 'automotive_manufacturing')
                    {
                        ?>
                          <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Smart Factory Solutions</h5>
                                    <p class="" style="font-size:14px">Implement IoT and analytics to monitor and optimize manufacturing lines.
                                    Achieve operational excellence with real-time production insights.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Predictive Supply Chain</h5>
                                    <p class="" style="font-size:14px">Forecast inventory needs and prevent disruptions with end-to-end visibility.
                                    Stay ahead with data-backed logistics and sourcing strategies..</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;"> Automated Quality Intelligence</h5>
                                    <p class=" " style="font-size:14px">Apply AI and computer vision to detect defects early.
                                    Improve consistency and reduce rework costs across production cycles.</p>
                                </div>
                            </div>

                           

                        </div>

                         <?php
                    }
                    if($title1 == 'real_estate')
                    {
                        ?>
                         <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Property Intelligence Dashboards</h5>
                                    <p class="" style="font-size:14px">Analyze market trends, neighborhood growth, and buyer activity.
                                    Deliver real-time property value insights to investors and agents..</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Smart Buyer &amp; Investor Profiling</h5>
                                    <p class="" style="font-size:14px">Use behavioral data to segment buyers by intent, budget, and location interest.
                                    Match leads to listings faster with precision targeting.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Portfolio Management &amp; Analytics</h5>
                                    <p class=" " style="font-size:14px">ATrack performance, ROI, and risk factors across real estate portfolios.
                                    Empower data-driven decisions for owners and developers.</p>
                                </div>
                            </div>

                           

                        </div>

                    <?php
                    }
                    if($title1 == 'information_technology')
                    {
                        ?>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Cloud-Native Data Engineering</h5>
                                    <p class="" style="font-size:14px">Design flexible data platforms using Azure, AWS, or GCP.
                                    Accelerate data flow and innovation across hybrid cloud environments.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">IT Performance Monitoring</h5>
                                    <p class="" style="font-size:14px">Gain visibility into infrastructure health, uptime, and user experiences.
                                    Resolve issues faster with automated alerting and diagnostics.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Cybersecurity Analytics</h5>
                                    <p class=" " style="font-size:14px">Detect threats early with behavioral data and AI.
                                    Strengthen digital resilience with real-time security intelligence..</p>
                                </div>
                            </div>

                           

                        </div>

                        <?php
                    }
                    if($title1 == 'banking_and_finance')
                    {

                         ?>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Fraud Detection Systems</h5>
                                    <p class="" style="font-size:14px">Use real-time monitoring and anomaly detection to flag suspicious activity.
                                    Protect customer accounts and maintain trust with AI-powered defense..</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Customer 360 &amp; Personalization</h5>
                                    <p class="" style="font-size:14px">Unify customer data to deliver tailored financial advice and product offerings.
                                    Boost engagement and loyalty through hyper-personalized experiences.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Regulatory Intelligence</h5>
                                    <p class=" " style="font-size:14px">Automate compliance reporting and track changing regulations with ease.
                                    Stay audit-ready and reduce legal risk through data automation.</p>
                                </div>
                            </div>

                           

                        </div>

                        <?php
                    }
                    if($title1 == 'retail_and_ecommerce')
                    {

                         ?>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Demand Forecasting &amp; Inventory Planning</h5>
                                    <p class="" style="font-size:14px">Predict demand trends using sales data and external signals.
                                    Reduce stockouts and overstock through smarter inventory control.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Personalized Shopping Experiences</h5>
                                    <p class="" style="font-size:14px">Track user behavior across channels to deliver curated product suggestions.
                                    Drive conversions with intelligent product recommendations and A/B testing.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Omni-Channel Retail Intelligence</h5>
                                    <p class=" " style="font-size:14px">Get a full view of customer behavior from store to screen.
                                    Optimize promotions and marketing strategies using real-time sales data.</p>
                                </div>
                            </div>

                           

                        </div>

                        <?php
                    }
                     if($title1 == 'education')
                    {
                        ?>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Student Engagement &amp; Progress Tracking</h5>
                                    <p class="" style="font-size:14px">Monitor academic performance and interaction patterns to improve learning.
                                    Identify at-risk students early with data-driven alerts.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Curriculum Effectiveness Analysis</h5>
                                    <p class="" style="font-size:14px">Evaluate course impact through feedback, assessments, and usage stats.
                                    Refine academic programs using real-time performance data.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Admissions &amp; Enrollment Insights</h5>
                                    <p class=" " style="font-size:14px">Track application trends, campaign success, and student retention.
                                    Make smarter recruitment decisions with unified admissions analytics.</p>
                                </div>
                            </div>

                           

                        </div>

                        <?php
                    }
                    if($title1 == 'oil_and_gas')
                    {
                         ?>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Operational Efficiency Monitoring</h5>
                                    <p class="" style="font-size:14px">Analyze sensor data from rigs, pipelines, and equipment in real-time.
                                    Improve uptime and reduce costly outages with predictive insights.</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:330px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Asset Lifecycle Management</h5>
                                    <p class="" style="font-size:14px">Track the performance and health of critical infrastructure over time.
                                    Optimize maintenance schedules and reduce unplanned downtime.</p>
                                </div>
                            </div>


                            <!-- Card 3 -->
                            <div class="col-md-4">
                                <div class="card p-3 rounded-4 border-0 shadow-sm" style="min-height:320px;">
                                    <img src="<?= ASSET_URL;?>img/service-2.png" class="" style="width:68px;height:68px;border-radius:8px;"/>
                                    <h5 class="fw-bold mt-3 text-dark" style="height: 60px;">Market &amp; Energy Forecasting</h5>
                                    <p class=" " style="font-size:14px">Use external and internal data to forecast prices, demand, and regulatory changes.
                                    Make strategic decisions with energy market intelligence at your fingertips.</p>
                                </div>
                            </div>

                           

                        </div>
                         <?php
                    }
                         ?>


                
                
            </div>
        </div>





    <!-- Features Cards Section -->

    
  
    <section  class="section-choice section">

      <div class="container ">

          <!-- Section Title -->
          <div class=" section-title text-center" >
                <h2 style="color: #2D087A;">Why Choose SmiloData</h2>
            </div><!-- End Section Title -->


                    <?php if($title1 == 'healthcare')
                    {?>
                        <div class="row g-5 ">

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4 ">
                                        <h4>Deliver Smarter Care with Unified Health Data</h4>
                                        <p style="font-size:14px;">Integrate EMRs, patient wearables, and diagnostics into one secure platform.
                                        Enable faster, data-driven clinical decisions and personalized treatment paths.</p>

                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Protect Patient Privacy with Scalable Security</h4>
                                        <p style="font-size:14px;">Build HIPAA-compliant architectures that safeguard sensitive data.
                                        Ensure 24/7 access with airtight governance and encryption.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Predict Outcomes with AI-Powered Insights</h4>
                                        <p style="font-size:14px;">Leverage predictive analytics to identify high-risk patients early.
                                        Reduce readmissions and improve population health management.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->


                        </div>       

                        <?php
                    }
                    if($title1 == 'tourism')
                    {
                        ?>
                         <div class="row g-5 ">

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4 ">
                                        <h4>Customize Traveler Journeys with Data</h4>
                                        <p style="font-size:14px;">Use behavior and booking patterns to tailor destination suggestions.
                                        Enhance loyalty with personalized offers and experiences.</p>

                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Adapt in Real Time with Travel Analytics</h4>
                                        <p style="font-size:14px;">Track demand shifts, seasonality, and traveler behavior instantly.
                                        Make agile decisions on promotions, staffing, and inventory.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Drive Revenue with Smart Pricing Models</h4>
                                        <p style="font-size:14px;">Implement AI-driven dynamic pricing to maximize occupancy.
                                        Stay competitive without sacrificing profit margins.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->


                        </div>    


                         <?php
                    }
                    if($title1 == 'automobile')
                    {
                        ?>
                         <div class="row g-5 ">

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4 ">
                                        <h4>Connect Cars to Real-Time Data Ecosystems</h4>
                                        <p style="font-size:14px;">Utilize telematics and IoT to enhance driver safety and performance.
                                        Enable predictive maintenance and remote diagnostics.</p>

                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Refine Sales with Behavioral Analytics</h4>
                                        <p style="font-size:14px;">Track buyer preferences, dealership activity, and location trends.
                                        Create personalized experiences that drive conversion.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Accelerate Innovation Through Digital Twins</h4>
                                        <p style="font-size:14px;">Simulate vehicle performance using real-world sensor data.
                                        Shorten R&amp;D cycles and reduce testing costs.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->


                        </div>    

                         <?php
                    }
                    if($title1 == 'automotive_manufacturing')
                    {
                        ?>
                          <div class="row g-5 ">

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4 ">
                                        <h4>Modernize Plants with Smart Data</h4>
                                        <p style="font-size:14px;">Implement IoT-powered automation to monitor real-time production.
                                        Minimize downtime and improve throughput across shifts.</p>

                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Track Supply Chain Health with Predictive Data</h4>
                                        <p style="font-size:14px;">Spot bottlenecks and optimize inventory across global networks.
                                        Strengthen procurement and reduce material waste.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->

                            <div class="col-xl-4 col-md-6 mb-2" >
                                <div class="feature-box ">
                                <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                    <div class="content py-4">
                                        <h4>Ensure Quality with AI-Driven Defect Detection</h4>
                                        <p style="font-size:14px;">Use vision systems and ML to catch flaws early.
                                        Reduce rework and deliver consistently high-quality products.</p>

                                    
                                    </div>
                                </div>
                            </div><!-- End Feature Borx-->


                        </div>    

                         <?php
                    }
                    if($title1 == 'real_estate')
                    {
                        ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Unlock Local Market Trends Instantly</h4>
                                            <p style="font-size:14px;">Access real-time property, zoning, and demographic data.
                                            Make faster, more informed buying and selling decisions.</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Target the Right Buyers with Data-Driven Outreach</h4>
                                            <p style="font-size:14px;">Use behavior analytics and CRM integrations to fine-tune campaigns.
                                            Maximize listing visibility and lead conversions.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Boost Portfolio ROI with Centralized Dashboards</h4>
                                            <p style="font-size:14px;">Track performance across multiple assets and locations.
                                            Forecast earnings, manage vacancies, and reduce risk.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    

                    <?php
                    }
                    if($title1 == 'information_technology')
                    {
                        ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Build Future-Ready Cloud Infrastructure</h4>
                                            <p style="font-size:14px;">Architect secure, scalable environments with cloud-native tools.
                                            Support agile app development and digital transformation.</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Monitor in Real Time with Full-Stack Observability</h4>
                                            <p style="font-size:14px;">Track usage, latency, and incidents across applications.
                                            Ensure 24/7 uptime and rapid response with smart alerts.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Secure Your Systems with Predictive Threat Detection</h4>
                                            <p style="font-size:14px;">Use machine learning to spot vulnerabilities before they’re exploited.
                                            Maintain compliance and protect customer trust.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    

                        <?php
                    }
                    if($title1 == 'banking_and_finance')
                    {

                         ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Combat Fraud with Real-Time AI Monitoring</h4>
                                            <p style="font-size:14px;">Analyze millions of transactions in seconds to flag anomalies.Protect accounts and reduce financial losses instantly.</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Offer Personalized Banking Experiences</h4>
                                            <p style="font-size:14px;">Use customer profiles to suggest tailored products and services.
                                            Boost engagement and lifetime value across all channels.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Simplify Compliance with Automated Reporting</h4>
                                            <p style="font-size:14px;">Streamline audits and filings using real-time regulatory data.
                                            Stay ahead of updates without added manual effort.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    


                        <?php
                    }
                    if($title1 == 'retail_and_ecommerce')
                    {

                         ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Increase Conversions with Personalized Shopping</h4>
                                            <p style="font-size:14px;">ATrack online behavior and tailor recommendations at every step.
                                            Drive higher cart values with AI-driven cross-sells and upsells..</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Forecast Inventory with Pinpoint Accuracy</h4>
                                            <p style="font-size:14px;">Avoid stockouts and overstocking by predicting demand by location.
                                            Align supply chain and fulfillment with real-time data.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Elevate Customer Loyalty with Data-Driven Campaigns</h4>
                                            <p style="font-size:14px;">Optimize email, ad, and push campaigns using purchase patterns.
                                            Retain more customers with smarter segmentation and targeting.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    

                        <?php
                    }
                     if($title1 == 'education')
                    {
                        ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Deliver Adaptive Learning at Scale</h4>
                                            <p style="font-size:14px;">Analyze student progress in real time to personalize learning.
                                            Spot gaps early and recommend targeted interventions.</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Streamline Operations with Centralized Data</h4>
                                            <p style="font-size:14px;">Unify academic, financial, and admissions data on one platform.
                                            Improve decision-making across departments and leadership.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Boost Retention with Predictive Insights</h4>
                                            <p style="font-size:14px;">Identify at-risk students before they drop off.
                                            Improve student outcomes through data-guided strategies.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    

                        <?php
                    }
                    if($title1 == 'oil_and_gas')
                    {
                         ?>
                            <div class="row g-5 ">

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                        <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4 ">
                                            <h4>Increase Uptime with Predictive Maintenance</h4>
                                            <p style="font-size:14px;">Use sensor data to forecast failures and schedule timely repairs.
                                            Cut downtime and extend equipment life.</p>

                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Monitor Operations with Real-Time Dashboards</h4>
                                            <p style="font-size:14px;">UTrack field performance, emissions, and safety metrics live.
                                            Enable faster decisions from drill site to boardroom.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->

                                <div class="col-xl-4 col-md-6 mb-2" >
                                    <div class="feature-box ">
                                    <img src="<?= ASSET_URL;?>img/service-3.png" class="w-100"/>
                                        <div class="content py-4">
                                            <h4>Drive Sustainability with Intelligent Resource Management</h4>
                                            <p style="font-size:14px;">Optimize energy use and reduce waste with AI-driven insights.
                                            Balance profitability and compliance across every operation.</p>

                                        
                                        </div>
                                    </div>
                                </div><!-- End Feature Borx-->


                            </div>    
                         <?php
                    }
                         ?>



           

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
                <div class="decor-lines5"><img src="<?= ASSET_URL;?>img/small-img.png"></div>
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

                    <?php if($title1 == 'healthcare')
                    {?>
                    
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Clinical Data Unification for Hospital Chain</h6>
                                        <p class="mt-4 mb-4 ">Unified EMR, lab results, and treatment history across 15+ facilities to enable real-time
                                        analytics—reducing diagnostic delays by 25% and enhancing patient care quality.</p>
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
                                    <h6 class="fw-bold mt-4">Population Health Analytics for Public Health Agency</h6>
                                    <p class="mt-4 mb-4 ">Integrated vaccination, disease surveillance, and demographic data to uncover health
                                    trends—supporting data-backed intervention and improving outreach efficiency by 40%.</p>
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
                    if($title1 == 'tourism')
                    {
                        ?>
                         <div class="card-container d-flex flex-row gap-3 pb-3">

                            <!-- Card 1 -->
                            <div class="scroll-card">
                                <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                <div class="position-relative pt-2">
                                    <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                    <h6 class="fw-bold mt-4">Dynamic Pricing &amp; Forecasting for Travel Platform</h6>
                                    <p class="mt-4 mb-4 ">Implemented an analytics engine to forecast demand and adjust package pricing
                                    dynamically—resulting in a 30% boost in occupancy rates and seasonal profitability.</p>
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
                                    <h6 class="fw-bold mt-4">Traveler Sentiment Analysis for National Tourism Board</h6>
                                    <p class="mt-4 mb-4 ">Analyzed reviews, social media, and survey data to identify top tourist pain points—guiding
                                    marketing strategy and improving visitor satisfaction by 22%.</p>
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
                    if($title1 == 'automobile')
                    {
                        ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Customer Insights Dashboard for National Dealer Network</h6>
                                        <p class="mt-4 mb-4 ">Consolidated sales, service, and inquiry data into a single dashboard—improving upselling
                                        and increasing dealer revenue by 20%.</p>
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
                                        <h6 class="fw-bold mt-4">Predictive Maintenance for Fleet Management</h6>
                                        <p class="mt-4 mb-4 ">Leveraged telematics and sensor data to anticipate vehicle issues—reducing service center
                                        visits by 30% and improving uptime for commercial fleets.</p>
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
                    if($title1 == 'automotive_manufacturing')
                    {
                        ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Line Performance Analytics for OEM</h6>
                                        <p class="mt-4 mb-4 ">Built a factory analytics solution integrating PLC and sensor data—enhancing OEE by 28%
                                        and lowering defect rates.</p>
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
                                        <h6 class="fw-bold mt-4">Supply Chain Visibility for Auto Parts Supplier</h6>
                                        <p class="mt-4 mb-4 ">Developed a real-time dashboard to track part flows and vendor performance—reducing
                                        procurement delays by 35% and improving supplier reliability.</p>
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
                    if($title1 == 'real_estate')
                    {
                        ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">LLand Portfolio Intelligence for Developer</h6>
                                        <p class="mt-4 mb-4 ">Developed a centralized analytics platform integrating zoning, market trends, and sales
                                        history—accelerating feasibility analysis and land acquisition by 40%.</p>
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
                                        <h6 class="fw-bold mt-4">Sales Funnel Optimization for Realty Firm</h6>
                                        <p class="mt-4 mb-4 ">Analyzed lead sources, buyer behavior, and channel performance—boosting conversion
                                        rates by 33% and lowering acquisition costs.</p>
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
                    if($title1 == 'information_technology')
                    {
                        ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">AI-Based Incident Management for Enterprise IT</h6>
                                        <p class="mt-4 mb-4 ">Enabled autonomous resolution of IT issues using a data-driven AI engine—cutting ticket
                                        resolution time by 65% and boosting SLA adherence.</p>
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
                                        <h6 class="fw-bold mt-4">IT Infrastructure Analytics for SaaS Company</h6>
                                        <p class="mt-4 mb-4 ">Monitored server logs, application metrics, and user behaviors to detect early system
                                        anomalies—resulting in 99.9% uptime and proactive support.</p>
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
                    if($title1 == 'banking_and_finance')
                    {

                         ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Risk Analytics for Loan Portfolio Optimization</h6>
                                        <p class="mt-4 mb-4 ">Created predictive models to assess borrower risk—reducing default rates by 18% while
                                        improving loan approval speed.</p>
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
                                        <h6 class="fw-bold mt-4">Fraud Detection Analytics for Digital Bank</h6>
                                        <p class="mt-4 mb-4 ">Used transaction pattern mining and real-time alerts to prevent fraudulent
                                        activities—minimizing financial losses and improving user trust.</p>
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
                    if($title1 == 'retail_and_ecommerce')
                    {

                         ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Customer Behavior Analytics for Online Retailer</h6>
                                        <p class="mt-4 mb-4 ">Utilized clickstream, purchase, and sentiment data to personalize offers in real-
                                        time—resulting in a 32% uplift in conversions.</p>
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
                                        <h6 class="fw-bold mt-4">Inventory Optimization for Fashion Brand</h6>
                                        <p class="mt-4 mb-4 ">Implemented demand forecasting models to optimize stock levels—cutting overstock by 25%
                                        and reducing out-of-stock incidents.</p>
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
                     if($title1 == 'education')
                    {
                        ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Student Performance Analytics for EdTech Platform</h6>
                                        <p class="mt-4 mb-4 ">Analyzed learning patterns and assessments—improving retention by 20% and
                                        personalizing content delivery at scale.</p>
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
                                        <h6 class="fw-bold mt-4">Curriculum Effectiveness Dashboard for University</h6>
                                        <p class="mt-4 mb-4 ">Mapped learning outcomes to academic performance and engagement—leading to a 15%
                                        boost in course completion rates.</p>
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
                    if($title1 == 'oil_and_gas')
                    {
                         ?>
                            <div class="card-container d-flex flex-row gap-3 pb-3">

                                <!-- Card 1 -->
                                <div class="scroll-card">
                                    <img src="<?= ASSET_URL;?>img/user.png"  class="img-circle"/>
                                    <div class="position-relative pt-2">
                                        <span class="position-absolute"><i class="bi bi-quote" style="color:#7336F133;font-size:40px;"></i></span>
                                        <h6 class="fw-bold mt-4">Operational Analytics for Pipeline Monitoring</h6>
                                        <p class="mt-4 mb-4 ">Implemented real-time analytics on pressure and flow data—preventing anomalies and
                                        reducing inspection overhead by 35%.</p>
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
                                        <h6 class="fw-bold mt-4">Exploration Data Insights for Upstream Operations</h6>
                                        <p class="mt-4 mb-4 ">Analyzed seismic, geological, and drilling data to improve site selection—cutting exploration
                                        costs by 22% and speeding up project starts.</p>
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

                        <?php if($title1 == 'healthcare')
                        {?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How can AI-driven diagnostics improve the accuracy of medical testing?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AI-driven diagnostics can analyze large sets of medical data, such as imaging, lab results, and patient history, to detect patterns that may go unnoticed by human doctors. This leads to more accurate diagnoses, faster treatment initiation, and improved patient outcomes.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What are the challenges in integrating electronic health records (EHR) across multiple healthcare systems?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Integrating EHR systems is challenging due to differences in data formats, lack of standardization, and data privacy concerns. Interoperability issues between different software platforms, and ensuring seamless data exchange without compromising patient confidentiality, are common hurdles.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How do healthcare organizations ensure compliance with data privacy laws, like HIPAA?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Healthcare organizations ensure compliance by implementing strict data encryption, secure storage solutions, access control mechanisms, and regular audits. Staff are trained on privacy protocols, and patient consent is obtained for data sharing and usage as required by regulations.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What role do wearable devices play in patient monitoring and chronic disease management?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Wearable devices monitor vital signs like heart rate, glucose levels, and blood pressure in real-time. They provide continuous data that helps doctors track chronic conditions, adjust treatment plans, and detect potential issues early, leading to better management of diseases like diabetes and hypertension.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How do healthcare providers measure the effectiveness of telemedicine
                                            solutions?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Effectiveness is measured by analyzing patient satisfaction, the quality of care provided through virtual visits, reduction in hospital readmissions, and improvements in health outcomes. Telemedicine solutions are also evaluated based on cost savings and increased access to healthcare in remote areas.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'tourism')
                        {
                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How is data being used to improve travel itineraries and personalized vacation
                                            packages?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Data analytics allows travel companies to analyze customer preferences, past trips, and real-time factors like weather, events, and local trends. This enables the creation of personalized itineraries and vacation packages that align with the traveler’s interests, ensuring a tailored and enjoyable experience.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What are the emerging trends in eco-tourism, and how can companies
                                            capitalize on them?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Emerging trends in eco-tourism include sustainable travel, eco-friendly accommodations, and wildlife conservation efforts. Companies can capitalize by offering eco-conscious travel options, promoting carbon offsetting programs, and partnering with destinations focused on preserving the environment.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How do social media platforms influence travel decisions and tourism
                                            marketing strategies?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Social media platforms like Instagram, Facebook, and YouTube serve as significant influencers in travel decisions. They showcase authentic travel experiences, user- generated content, and destination promotions. Tourism companies leverage social media by sharing inspiring content, collaborating with influencers, and runningtargeted ad campaigns.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What technological advancements are revolutionizing the travel booking process?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Technological advancements like artificial intelligence, machine learning, and chatbots are streamlining the travel booking process. AI is used for personalized recommendations, while chatbots assist with instant customer service. Additionally, blockchain technology is being used for secure and transparent transactions in the travel sector.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How can the tourism industry reduce its carbon footprint while attracting more travelers?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        The industry can reduce its carbon footprint by encouraging sustainable travel practices, promoting eco-friendly accommodations, and using renewable energy sources for transportation. Companies can also adopt carbon offset programs and invest in initiatives that protect natural resources and wildlife.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'automobile')
                        {
                            ?>
                              <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How is vehicle connectivity improving the customer driving experience?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Vehicle connectivity enhances the driving experience by offering real-time navigation updates, vehicle diagnostics, and remote control features. It enables features like hands-free calling, automatic parking assistance, and collision warnings, creating a safer, more convenient driving experience.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What are the benefits and challenges of using autonomous vehicles in commercial fleets?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Autonomous vehicles offer benefits like improved safety, lower operational costs, and increased efficiency. However, challenges include regulatory hurdles, public acceptance, technological limitations in complex environments, and the need for a robust infrastructure to support autonomous driving.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How does the automotive industry benefit from real-time data analysis in
                                            manufacturing processes?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Real-time data analysis helps automotive manufacturers monitor production efficiency, detect bottlenecks, and identify quality issues as they arise. This improves production speed, reduces waste, enhances quality control, and enables more flexible manufacturing processes.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What is the future of electric vehicles (EVs) and their impact on the traditional automobile market?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        EVs are expected to become mainstream, driven by advancements in battery technology, lower costs, and stronger environmental policies. They will likely reduce the demand for internal combustion engine (ICE) vehicles, reshaping the automotive market with a greater emphasis on sustainability and energy efficiency.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How do automakers ensure the integration of AI in vehicle safety systems?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Automakers use AI to develop systems such as automatic emergency braking, lane- keeping assistance, and collision detection. These systems analyze sensor data in real time to make split-second decisions, enhancing vehicle safety and preventing accidents.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'automotive_manufacturing')
                        {
                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How does lean manufacturing benefit automotive production and reduce
                                            waste?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Lean manufacturing focuses on minimizing waste while maximizing productivity. It emphasizes continuous improvement, streamlining processes, and reducing inventory, which leads to cost savings, faster production times, and higher-quality products in the automotive sector.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What role does 3D printing play in the production of automotive components?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        3D printing allows for rapid prototyping and the production of complex automotive components at a lower cost. It reduces lead times, minimizes material waste, and enables the production of customized or small-batch parts, which is especially useful in high-performance or luxury vehicles.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How can automotive manufacturers implement Industry 4.0 technologies to stay competitive?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Industry 4.0 technologies such as automation, IoT, and AI help automotive manufacturers streamline production, improve quality control, and reduce operational costs. By adopting smart factories and using real-time data, manufacturers can enhance efficiency, flexibility, and product innovation.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            How does predictive maintenance reduce downtime and improve productivity
                                            in automotive manufacturing?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Predictive maintenance uses sensors and data analytics to monitor equipment health and predict failures before they occur. This allows manufacturers to schedule maintenance during non-peak times, reducing unplanned downtime, improving asset longevity, and optimizing production schedules.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            What are the environmental impacts of automotive manufacturing, and how
                                            can they be mitigated?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Automotive manufacturing can result in high energy consumption, waste generation, and emissions. To mitigate these impacts, manufacturers can adopt sustainable practices such as using renewable energy, recycling materials, and reducing waste through lean manufacturing and eco-friendly design.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'real_estate')
                        {
                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How is virtual reality (VR) being used in real estate marketing and property showings?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        VR allows prospective buyers or renters to take immersive, 3D virtual tours of properties without being physically present. This enhances the buying experience by helping clients explore different properties in detail, saving time and broadening the market for sellers.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What are the key benefits of blockchain technology for real estate transactions?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Blockchain ensures transparency, reduces fraud, and accelerates the real estate transaction process by providing a secure, tamper-proof record of ownership and contractual details. It also minimizes the need for intermediaries and simplifies the process of property transfers.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How does big data impact real estate investment strategies and property
                                            valuations?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Big data allows investors to analyze market trends, demographics, property prices, and other relevant factors to make more informed investment decisions. This helps in identifying high-growth areas, understanding buyer preferences, and improving property valuation accuracy.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What trends are reshaping the commercial real estate market in urban areas?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Trends include the rise of flexible office spaces, increased demand for green buildings with energy-efficient features, and the growing importance of mixed-use developments. These trends reflect shifts in how businesses and individuals approach workspaces and urban living.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How can real estate companies utilize AI to improve property management services?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AI can help real estate companies optimize maintenance schedules, improve tenant experiences through automated responses, and analyze data to forecast demand for properties. This increases operational efficiency and enhances service delivery to clients and tenants.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                        }
                        if($title1 == 'information_technology')
                        {
                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            What are the best practices for maintaining cybersecurity in a rapidly evolving
                                            IT landscape?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Best practices for cybersecurity include implementing multi-factor authentication, using encryption for data at rest and in transit, regularly updating security patches, training employees on phishing and other cyber threats, and adopting a zero-trust security model where every request is verified.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            How do IT companies ensure data integrity and reliability in cloud-based services?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        IT companies ensure data integrity by using redundant storage, encryption, and regular backups. They implement rigorous monitoring systems, automated error- checking protocols, and integrity checks to verify that data remains accurate and accessible. Service-level agreements (SLAs) also outline uptime and reliability guarantees.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            What are the key benefits of adopting containerization for software development?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Containerization offers several benefits, such as improved scalability, portability across different environments, faster deployment, and simplified version control. Containers isolate applications and their dependencies, making it easier to test and deploy software consistently across diverse platforms.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            How can IT teams manage and monitor an increasing number of IoT devices in
                                            an enterprise?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        IT teams manage IoT devices by implementing centralized device management platforms, using automated monitoring tools to detect anomalies, and setting up security protocols to prevent unauthorized access. Data aggregation platforms help streamline device data collection, and machine learning can assist in predictive maintenance.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            What steps should organizations take to prepare their IT infrastructure for future technological advancements?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Organizations should regularly upgrade their hardware and software, invest in scalable cloud infrastructure, and implement a flexible IT architecture that can support emerging technologies. Additionally, continuous employee training and staying updated with tech trends are key to future-proofing IT infrastructure.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'banking_and_finance')
                        {

                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How is artificial intelligence transforming risk management in the banking
                                            industry?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AI is transforming risk management by analyzing vast amounts of financial data to
                                        identify trends, predict risks, and detect fraudulent activities in real-time. Machine
                                        learning models can also forecast market movements, helping banks better manage
                                        credit risk, market risk, and operational risk.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What is the future of mobile banking, and how are banks ensuring its security?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        The future of mobile banking involves increased personalization through AI-driven
                                        services, seamless user experiences, and faster transactions. Banks ensure security
                                        by using multi-factor authentication, encryption, biometrics, and AI-based fraud
                                        detection systems to protect users from threats.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How does blockchain technology streamline financial transactions and reduce fraud?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        CBlockchain technology creates secure, transparent, and immutable records of
                                        transactions. It reduces fraud by providing verifiable and transparent transaction
                                        histories, eliminating intermediaries, and ensuring the integrity of data through
                                        cryptographic methods. This increases trust and efficiency in financial transactions.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What impact is financial technology (fintech) having on traditional banking
                                            services?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Fintech is disrupting traditional banking by offering more agile, customer-centric
                                        services such as peer-to-peer lending, mobile payments, and cryptocurrency
                                        exchanges. It is pushing banks to adopt innovative technologies like AI and
                                        blockchain to compete with digital-first financial services.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How do banks use big data to create personalized financial products and
                                            services?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Banks use big data to analyze customer spending habits, financial history, and
                                        preferences. This data helps create tailored financial products such as personalized
                                        loan offers, customized savings plans, and targeted investment recommendations,
                                        enhancing customer satisfaction and loyalty.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'retail_and_ecommerce')
                        {

                            ?>
                              <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            What impact do AI-driven product recommendations have on customer
                                            retention in e-commerce?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AI-driven product recommendations enhance the shopping experience by
                                        personalizing it for each user, suggesting items based on past behavior, preferences,
                                        and browsing history. This not only boosts sales but also increases customer
                                        retention by offering a more relevant and convenient shopping experience.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            How can retailers balance personalized shopping experiences with data
                                            privacy concerns?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Retailers balance personalization and privacy by adhering to data protection laws like
                                        GDPR, offering clear consent options for data usage, and implementing robust data
                                        security measures. Customers should feel confident that their personal data is safe
                                        while receiving the benefits of tailored recommendations.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            What are the most effective strategies for managing inventory in a global e-
                                            commerce market?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Effective strategies include using AI and predictive analytics to forecast demand,
                                        automating restocking processes, and employing a just-in-time inventory system to
                                        minimize overstocking and understocking. Real-time data and integrated supply
                                        chain systems ensure inventory is managed efficiently across global markets.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            How do augmented reality (AR) and virtual reality (VR) enhance online
                                            shopping experiences?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AR and VR enable customers to visualize products in their real-world environment or
                                        in immersive 3D settings. For instance, AR allows users to see how furniture looks in
                                        their homes, while VR can offer a virtual &quot;try before you buy&quot; experience, increasing
                                        engagement and reducing return rates.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How is the growth of mobile commerce changing the retail landscape?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        The growth of mobile commerce is leading to increased sales through mobile apps
                                        and optimized websites for smartphones. Retailers are focusing on mobile-first
                                        strategies, such as mobile payment options, one-click purchases, and location-based
                                        offers, enhancing the convenience and speed of the shopping experience.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'education')
                        {
                            ?>
                              <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How is AI being integrated into personalized learning systems in schools?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        AI is integrated into personalized learning systems by analyzing student data to tailor
                                        lesson plans and assignments to individual learning speeds and styles. This enables
                                        educators to provide targeted interventions, enhancing student engagement and
                                        improving learning outcomes.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What role do virtual classrooms and online learning platforms play in globaleducation accessibility?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Virtual classrooms and online platforms break down geographical barriers, offering
                                        quality education to students in remote or underserved areas. They allow flexible
                                        learning schedules, access to diverse courses, and opportunities for collaborative
                                        learning, making education more accessible and inclusive.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How can educational institutions better utilize data analytics to improve student success rates?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Educational institutions can use data analytics to track student performance, identify
                                        at-risk students early, and provide timely interventions. Analyzing trends in student
                                        behavior, engagement, and learning outcomes helps educators develop strategies to
                                        improve retention and academic achievement.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What are the challenges of implementing gamified learning environments in traditional classrooms?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Challenges include resistance from teachers and parents, the need for sufficient
                                        technology infrastructure, and ensuring that gamification doesn&#39;t overshadow core
                                        educational objectives. Balancing fun with learning outcomes and maintaining
                                        student focus can also be challenging in gamified environments.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How do educational institutions manage the digital divide to ensure equal access to learning resources?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Educational institutions can address the digital divide by providing students with
                                        access to technology through programs that offer devices and internet subsidies.
                                        They can also partner with organizations to deliver digital literacy programs, ensuring
                                        that all students, regardless of background, have access to necessary learning tools.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        if($title1 == 'oil_and_gas')
                        {
                            ?>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button shadow-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">
                                            How can predictive maintenance in the oil and gas industry help reduce operational costs?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Predictive maintenance uses sensors and real-time data analysis to detect potential
                                        equipment failures before they happen. This reduces unplanned downtime, extends
                                        the lifespan of machinery, and lowers repair costs, ultimately saving money and
                                        improving operational efficiency.
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat as needed -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">
                                            What are the environmental implications of hydraulic fracturing (fracking), and
                                            how are they being addressed?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        The environmental concerns of fracking include groundwater contamination, methane
                                        leaks, and habitat disruption. These are being addressed through better regulatory
                                        practices, improved well integrity, using less harmful chemicals, and implementing
                                        advanced monitoring technologies to track emissions and environmental impact.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree">
                                            How is the integration of IoT technology transforming operations in oil and gas
                                            fields?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        IoT technology enables real-time monitoring of equipment, pipelines, and oil rigs,
                                        providing valuable data for operational efficiency and safety. Sensors track
                                        performance metrics, detect leaks, and monitor environmental conditions, leading to
                                        faster responses and optimized resource management.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFour">
                                            What role does big data play in optimizing drilling operations and supply chain
                                            management?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Big data analytics helps optimize drilling operations by analyzing geological data,
                                        weather conditions, and historical performance. It also streamlines supply chain
                                        management by forecasting demand for materials, predicting equipment failure, and
                                        optimizing logistics, reducing costs and improving overall efficiency.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFive">
                                            How can machine learning algorithms predict and mitigate equipment failures
                                            in offshore drilling rigs?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                        Machine learning algorithms analyze historical data from sensors on offshore rigs to
                                        detect patterns that indicate potential equipment failure. These predictive models
                                        help operators schedule maintenance before a failure occurs, preventing costly
                                        downtime and enhancing the safety of operations.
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







</body>

</html>