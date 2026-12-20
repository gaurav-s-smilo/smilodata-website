<?php 
require_once(__DIR__ .'/core/main-core.php'); 
$page_name = 'Terms of Service';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$nav_title = "Terms-of-service";
$title = "Terms of Service";
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once(__DIR__ .'/plugins/head.php'); ?>

<body class="index-page">

<?php  require_once(__DIR__ .'/plugins/header.php');?>

  <main class="main">

    <section id="hero" class="hero section text-md-start text-center hero-banner" style="max-height:60vh">

        <img src="<?= ASSET_URL;?>img/toc.jpg" alt=""  class="w-100">

        <div class="container  " >
            <div class="">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL;?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= ucwords($title) ;?></li>
                </ol>
            </div>
            <div class="row justify-content-start my-5">
                <div class="col-lg-5 py-5">
                    <h2><?= ucwords($title) ;?></h2>
                    <h3>Using Smilodata.com</h3>
                    <p class="mt-md-3 mt-5">Updated : 16th May, 2025</p>
                    
                </div>
            </div>
        </div>

</section>
      
  <div class="container my-5">
    <h1> Terms of Service </h1>
    <p>Welcome to SmiloData! These Terms of Service govern your use of our website and services. By accessing or using our website, you agree to comply with these terms. If you do not agree, please do not use our services.</p>
    <hr>
  <br>
  <div>
    <h2>Acceptance of Terms</h2>
    <p>By using our website, you confirm that you are at least 18 years old or have the consent of a parent or guardian. If you are using our services on behalf of an organization, you represent that you have the authority to bind that organization to these terms.</p>
    <ul>
        <li>You agree to use our services only for lawful purposes and in accordance with these terms.</li>
        <li>You agree not to use our services in any way that violates any applicable federal, state, local, or international law or regulation.</li>
        <li>You agree not to use our services for the purpose of exploiting, harming, or attempting to exploit or harm minors in any way.</li>
    </ul>

  </div>
 <br>
  <div>
    <h2>Services Provided</h2>
    <p>SmiloData offers professional data engineering, data analytics, AI modeling, and business intelligence services. We may update, change, or discontinue parts of the Services at our sole discretion without prior notice.</p>
  </div>
  <br>
  <div>
    <h2>Use of the Website</h2>
    <p>You are responsible for maintaining the confidentiality of your account and password and for restricting access to your computer. You agree to accept responsibility for all activities that occur under your account or password.</p>
    <ul>
        <li>You agree to notify us immediately of any unauthorized use of your account or any other breach of security.</li>
        <li>We reserve the right to refuse service, terminate accounts, or remove or edit content in our sole discretion.</li>
        <li>You agree not to use any robot, spider, or other automatic devices, process, or means to access the website for any purpose.</li>
    </ul>
  </div>
   <br>
  <div>
    <h2>Intellectual Property</h2>
    <p>All content on this Site, including but not limited to text, graphics, logos, data visualizations, icons, and software, is the intellectual property of SmiloData or its licensors. You may not copy, reproduce, or distribute any part of the Site without written permission.</p>
  </div>
  <br>
  <div>
    <h2>Confidentiality</h2>
    <p>SmiloData respects the confidentiality of our clients. All project data, insights, and reports shared with clients are kept confidential and will not be disclosed to third parties without prior consent, unless required by law.</p>
  </div>
  <br>
  <div>
    <h2>Client Responsibilities</h2>
    <p>As a client, you agree to provide accurate and complete information necessary for us to perform our services. You are responsible for ensuring that any data you provide is free from any third-party claims.</p>
    <ul>
        <li>You agree to cooperate with us in the performance of our services.</li>
        <li>You agree to provide us with access to your systems and personnel as necessary for us to perform our services.</li>
        <li>You agree to comply with all applicable laws and regulations in connection with your use of our services.</li> 
    </ul>
  </div>
  <br>
  <div>
    <h2>Payments & Billing</h2>
    <p>Unless otherwise agreed in writing:</p>
    <ul>
        <li>All fees for services are due in full as per the invoice terms.</li>
        <li>Late payments may incur additional charges.</li>
        <li>All amounts are exclusive of applicable taxes and duties, which will be added as required by law.</li> 
    </ul>
  </div>
  <br>
  <div>
    <h2>Limitation of Liability</h2>
    <p>To the maximum extent permitted by applicable law, SmiloData shall not be liable for any indirect, incidental, special, or consequential damages resulting from your use or inability to use our Services, even if we have been advised of the possibility of such damages.</p>
  </div>
  <br>
  <div>
    <h2>Third-Party Links</h2>
    <p>Our Site may contain links to third-party websites. These links are provided for convenience and do not signify endorsement. We have no control over third-party content and are not responsible for any losses or damages incurred from their use.</p>
  </div>
  <br>
  <div>
    <h2>Termination</h2>
    <p>We reserve the right to suspend or terminate your access to the Site or Services at any time, without notice, for conduct that we believe violates these Terms or is harmful to other users or us.</p>
  </div>
  <br>
  <div>
    <h2>Governing Law</h2>
    <p>These Terms shall be governed and construed in accordance with the laws of India. Any disputes arising under these Terms shall be subject to the exclusive jurisdiction of the courts located in Bengaluru, Karnataka, India.</p>
  </div>
  <br>
  <div>
    <h2>Amendments</h2>
    <p>SmiloData reserves the right to modify these Terms at any time. Updated versions will be posted on this page with a revised effective date. Continued use of the Site after changes constitutes your acceptance of the new Terms.</p>
  </div>
    <br>
  <div>
    <h2>Contact Us</h2>
    <p>If you have any questions about these Terms, please contact us at:</p>
     <ul>
        <li>Email: contact@smilodata.com</li>
        <li> Address: Banglore, INDIA</li>
        
    </ul>
  </div>
<hr>


</div>

  </main>

<?php 
    require_once(__DIR__ . '/plugins/footer.php');
    require_once(__DIR__ . '/plugins/script.php');
?>

</body>

</html>