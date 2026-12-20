<?php 
require_once(__DIR__ .'/core/main-core.php'); 
$page_name = 'Privacy Policy';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$nav_title = "Privacy-Policy";
$title = "Privacy Policy";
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
    <h1>Privacy Policy</h1>
    <p>SmiloData is committed to protecting your privacy. This Privacy Policy explains how we collect, use, share, and protect personal information through our website [www.smilodata.com] (“Site”) and the services (“Services”) we offer.
    By using our Site and Services, you agree to the terms of this Privacy Policy.</p>
    <hr>
  <br>
   <h2>1. Information We Collect</h2>

  <h3>a. Information You Provide</h3>
  <ul>
    <li>Name, email address, phone number, company name, and job title</li>
    <li>Project or service-related queries submitted via contact forms</li>
    <li>Payment and billing details (if applicable)</li>
  </ul>

  <h3>b. Automatically Collected Data</h3>
  <ul>
    <li>IP address and browser type</li>
    <li>Device type and operating system</li>
    <li>Pages visited and referring URLs</li>
    <li>Date and time of access</li>
  </ul>

  <h3>c. Cookies and Tracking Technologies</h3>
  <p>We use cookies to:</p>
  <ul>
    <li>Improve website performance and user experience</li>
    <li>Understand user behavior and preferences</li>
    <li>Collect analytics and traffic data (e.g., via Google Analytics)</li>
  </ul>
  <p>You can disable cookies via your browser settings, but this may affect site functionality.</p>

  <h2>2. How We Use Your Information</h2>
  <ul>
    <li>Provide and improve our Services</li>
    <li>Respond to inquiries and provide customer support</li>
    <li>Send administrative or promotional emails (only if opted-in)</li>
    <li>Analyze website usage and trends</li>
    <li>Maintain site security and prevent fraud</li>
  </ul>

  <h2>3. Sharing of Information</h2>
  <p>We do <strong>not</strong> sell, rent, or trade your personal data. We may share your information with:</p>
  <ul>
    <li>Service providers and vendors working on our behalf (under strict confidentiality agreements)</li>
    <li>Government or regulatory authorities if required by law</li>
    <li>In connection with a business transfer such as a merger or acquisition</li>
  </ul>

  <h2>4. Data Security</h2>
  <p>We implement industry-standard security measures to protect your data, including:</p>
  <ul>
    <li>HTTPS encryption</li>
    <li>Secure servers and firewalls</li>
    <li>Access control and limited internal data handling</li>
  </ul>
  <p>Despite our efforts, no online system is 100% secure. We encourage you to take steps to protect your own data (e.g., secure passwords, avoid public Wi-Fi).</p>

  <h2>5. Your Rights</h2>
  <p>Depending on your location, you may have the right to:</p>
  <ul>
    <li>Access the personal data we hold about you</li>
    <li>Request corrections or updates</li>
    <li>Request deletion of your data</li>
    <li>Opt-out of marketing communications</li>
  </ul>
  <p>To exercise any of these rights, contact us at <a href="mailto:privacy@smilodata.com">contact@smilodata.com</a>.</p>

  <h2>6. Retention of Data</h2>
  <p>We retain your personal information only for as long as necessary:</p>
  <ul>
    <li>To fulfill the purpose for which it was collected</li>
    <li>To comply with legal obligations</li>
    <li>To resolve disputes or enforce our agreements</li>
  </ul>

  <h2>7. Children’s Privacy</h2>
  <p>Our Services are not intended for use by children under the age of 16. We do not knowingly collect personal information from children. If you believe we have collected such data, please contact us for prompt removal.</p>

  <h2>8. International Users</h2>
  <p>If you are accessing the Site from outside India, you agree to the processing of your personal information in accordance with this Privacy Policy and Indian data protection laws.</p>

  <h2>9. Changes to This Policy</h2>
  <p>We may update this Privacy Policy from time to time. We encourage you to review this page periodically. Continued use of our Site or Services after changes indicates your acceptance of the revised policy.</p>

  <h2>10. Contact Us</h2>
  <p>For questions or concerns regarding this Privacy Policy, please contact us at:</p>
  <p><strong>Email:</strong> <a href="mailto:privacy@smilodata.com">contact@smilodata.com</a><br>
     <strong>Address:</strong>Banglore, INDIA</p>
<hr>


</div>

  </main>

<?php 
    require_once(__DIR__ . '/plugins/footer.php');
    require_once(__DIR__ . '/plugins/script.php');
?>

</body>

</html>