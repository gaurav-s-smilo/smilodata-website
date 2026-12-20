/* Dashboard Scripts */
function formatDate(date) {
  return date.toLocaleDateString("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric"
  }).replace(/ /g, '-');
}

function getDateRanges() {
  const today = new Date();
  const startOfWeek = new Date(today);
  startOfWeek.setDate(today.getDate() - today.getDay() + 1); // Monday
  const endOfWeek = new Date(startOfWeek);
  endOfWeek.setDate(startOfWeek.getDate() + 6);

  const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
  const startOf3Months = new Date(today.getFullYear(), today.getMonth() - 2, 1);
  const startOf6Months = new Date(today.getFullYear(), today.getMonth() - 5, 1);
  const startOfYear = new Date(today.getFullYear(), 0, 1);

  return {
    "This week": `${formatDate(startOfWeek)} - ${formatDate(endOfWeek)}`,
    "This month": `${formatDate(startOfMonth)} - ${formatDate(today)}`,
    "Last 3 months": `${formatDate(startOf3Months)} - ${formatDate(today)}`,
    "Last 6 months": `${formatDate(startOf6Months)} - ${formatDate(today)}`,
    "This year": `${formatDate(startOfYear)} - ${formatDate(today)}`
  };
}

function updateDateRange() {
  const reportSelect = document.getElementById("reportSelect");
  const dateRange = document.getElementById("dateRange");

  if (reportSelect && dateRange) {
    const selected = reportSelect.value;
    const ranges = getDateRanges();
    dateRange.textContent = ranges[selected] || '';
  }
}

function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  const mainContent = document.getElementById("mainContent");
  const toggleIcon = document.getElementById("sidebarToggle");

  if (sidebar && mainContent && toggleIcon) {
    sidebar.classList.toggle("collapsed");
    mainContent.classList.toggle("collapsed");

    if (sidebar.classList.contains("collapsed")) {
      toggleIcon.classList.remove("bi-x");
      toggleIcon.classList.add("bi-list");
    } else {
      toggleIcon.classList.remove("bi-list");
      toggleIcon.classList.add("bi-x");
    }
  }
}

/* Dashboard Script Ends */
document.addEventListener("DOMContentLoaded", () => {
  const reportSelect = document.getElementById("reportSelect");
  const dateRange = document.getElementById("dateRange");

  if (reportSelect && dateRange) {
    updateDateRange(); // ✅ only run if elements exist
  }

  const sidebar = document.getElementById("sidebar");
  const toggleIcon = document.getElementById("sidebarToggle");

  if (sidebar && toggleIcon) {
    if (sidebar.classList.contains("collapsed")) {
      toggleIcon.classList.add("bi-list");
    } else {
      toggleIcon.classList.add("bi-x");
    }
  }
});