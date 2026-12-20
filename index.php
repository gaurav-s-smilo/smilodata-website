<?php 
require_once(__DIR__ .'/core/main-core.php'); 
$page_name = 'SmiloData.com';
$meta = array(
    'title' => 'SmiloData - AI-Driven Data Engineering & Analytics for Business Growth',
    'description' => 'SmiloData is a leading data engineering and analytics company that specializes in integrating data engineering, data science, and analytics to tackle complex business challenges across various industries.',
    'keywords' => 'data engineering, data analytics, data science, business intelligence, artificial intelligence, machine learning',
    'author' => 'SmiloData'
);
$nav_title = "home";
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once(__DIR__ .'/plugins/head.php'); ?>

<body class="index-page">

<?php  require_once(__DIR__ .'/plugins/header.php');?>

  <main class="main">
      
  <?php require_once(__DIR__ .'/plugins/main_hero.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_about_us.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_feature.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_contact_call.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_services.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_industries.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_clients.php'); ?>
  <?php //require_once(__DIR__ .'/plugins/home_testimonials.php'); ?>
  <?php require_once(__DIR__ .'/plugins/home_footer_caller.php'); ?>
   
  </main>

<?php 
    require_once(__DIR__ . '/plugins/footer.php');
    require_once(__DIR__ . '/plugins/script.php');
?>

</body>

</html>