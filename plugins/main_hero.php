<!-- Hero Section with Background Carousel -->
<section id="hero" class="hero section text-md-start text-center position-relative">

  <!-- Carousel as background -->
  <div id="heroCarousel" class="carousel slide carousel-fade position-absolute w-100 h-100" data-bs-ride="carousel">
    <div class="carousel-inner h-100">
      <div class="carousel-item active h-100">
        <img src="<?= ASSET_URL; ?>img/banner1.jpg" class="d-block w-100 h-100 object-fit-cover" alt="...">
      </div>
      <div class="carousel-item h-100">
        <img src="<?= ASSET_URL; ?>img/banner2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="...">
      </div>
      <div class="carousel-item h-100">
        <img src="<?= ASSET_URL; ?>img/banner3.jpg" class="d-block w-100 h-100 object-fit-cover" alt="...">
      </div>
    </div>
  </div>

  <!-- Overlayed Content -->
  <div class="container position-relative text-white py-5" style="z-index: 2;">
    <div class="row justify-content-start ">
      <div class="col-lg-6">
        <h2 class="fw-bold">Turn Your Data into Faster Decisions and Measurable Growth</h2>
        <p>SmiloData helps organizations modernize data, automate insights, and scale AI solutions that solve real business problems.</p>
      
          <a href="<?= SITE_URL; ?>#services" class="border-btn mt-3btn-big-border">Explore Services</a>
          <a href="<?= SITE_URL; ?>contact-us/" class="btn-white mt-3 " style="margin-let: 40px;">Contact Us</a>
       
      </div>
    </div>
  </div>

  <!-- Dark overlay for readability -->
  <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

</section>