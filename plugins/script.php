
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <!-- <script src="<?= ASSET_URL;?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="<?= ASSET_URL;?>vendor/php-email-form/validate.js"></script> -->
  <!-- <script src="<?= ASSET_URL;?>vendor/aos/aos.js"></script> -->
  <!-- <script src="<?= ASSET_URL;?>vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?= ASSET_URL;?>vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?= ASSET_URL;?>vendor/purecounter/purecounter_vanilla.js"></script> --> 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

  <!-- Main JS File -->
  <script src="<?= ASSET_URL;?>js/main.js"></script>



  <script>
  let prevScrollPos = window.pageYOffset;
  const navbar = document.getElementById("header");

  window.addEventListener("scroll", () => {
    const currentScrollPos = window.pageYOffset;

    if (prevScrollPos > currentScrollPos) {
      // Scrolling up
      navbar.style.top = "0";
    } else {
      // Scrolling down
      navbar.style.top = "-100px"; // or set to height of navbar
    }

    prevScrollPos = currentScrollPos;
  });
</script>

<script>
      function openTab(evt, tabId) {
  // Hide all tab contents
  const tabContents = document.querySelectorAll('.tab-content');
  tabContents.forEach(content => content.style.display = 'none');

  // Remove active class from all tabs
  const tabs = document.querySelectorAll('.tab');
  tabs.forEach(tab => tab.classList.remove('active'));

  // Show selected tab content
  document.getElementById(tabId).style.display = 'block';

  // Add active class to clicked tab
  evt.currentTarget.classList.add('active');
}

</script>
  

<script>
	const tabsBox = document.querySelector(".tabs-box"),
	allTabs = tabsBox.querySelectorAll(".tab"),
	arrowIcons = document.querySelectorAll(".icon i");
	let isDragging = false;
	const handleIcons = (scrollVal) => {
	let maxScrollableWidth = tabsBox.scrollWidth - tabsBox.clientWidth;
	arrowIcons[0].parentElement.style.display = scrollVal <= 0 ? "none" : "flex";
	arrowIcons[1].parentElement.style.display =
		maxScrollableWidth - scrollVal <= 1 ? "none" : "flex";
	};
	arrowIcons.forEach((icon) => {
	icon.addEventListener("click", () => {
		// if clicked icon is left, reduce 350 from tabsBox scrollLeft else add
		let scrollWidth = (tabsBox.scrollLeft += icon.id === "left" ? -340 : 340);
		handleIcons(scrollWidth);
	});
	});
	allTabs.forEach((tab) => {
	tab.addEventListener("click", () => {
		tabsBox.querySelector(".active").classList.remove("active");
		tab.classList.add("active");
	});
	});
	const dragging = (e) => {
	if (!isDragging) return;
	tabsBox.classList.add("dragging");
	tabsBox.scrollLeft -= e.movementX;
	handleIcons(tabsBox.scrollLeft);
	};
	const dragStop = () => {
	isDragging = false;
	tabsBox.classList.remove("dragging");
	};
	tabsBox.addEventListener("mousedown", () => (isDragging = true));
	tabsBox.addEventListener("mousemove", dragging);
	document.addEventListener("mouseup", dragStop);




</script>