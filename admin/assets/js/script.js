//sidebar
const sidebar = document.querySelector(".sidebar");
const toggleBtn = document.getElementById("sidebarToggle");
const footer = document.querySelector(".footer");
const mainContent = document.querySelector(".mainContent");
toggleBtn.addEventListener("click", () => {
  sidebar.classList.toggle("collapsed");
  // toggleBtn.classList.toggle("shifted");
  mainContent.classList.toggle("shifted")
});
// Auto add 'active' class based on current page URL
const currentPage = window.location.pathname.split("/").pop();
document.querySelectorAll(".sidebar-link").forEach(link => {
  const linkPage = link.getAttribute("href");
  if (linkPage === currentPage) {
    link.classList.add("active");
  } else {
    link.classList.remove("active");
  }
});



//fullscreen toggle
document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("fullscreenToggle");
  const maximizeIcon = document.getElementById("maximizeIcon");
  const minimizeIcon = document.getElementById("minimizeIcon");

  toggleBtn.addEventListener("click", (e) => {
    e.preventDefault();

    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen();
      maximizeIcon.classList.add("d-none");
      minimizeIcon.classList.remove("d-none");
    } else {
      document.exitFullscreen();
      maximizeIcon.classList.remove("d-none");
      minimizeIcon.classList.add("d-none");
    }
  });
});



//dashboard page
document.addEventListener('DOMContentLoaded', function() {
  // Revenue Chart
  const revenueCtx = document.getElementById('revenueChart').getContext('2d');
  const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Revenue',
        data: [18000, 19000, 18500, 21000, 22000, 23000, 24000, 24500, 23500, 25000, 24582, 26000],
        borderColor: '#4A90E2',
        backgroundColor: 'rgba(74, 144, 226, 0.1)',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: false,
          grid: {
            drawBorder: false
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      }
    }
  });

  // Category Chart
  const categoryCtx = document.getElementById('categoryChart').getContext('2d');
  const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
      labels: ['Electronics', 'Clothing', 'Home & Kitchen', 'Books', 'Sports'],
      datasets: [{
        data: [35, 25, 20, 12, 8],
        backgroundColor: [
          '#4A90E2',
          '#27AE60',
          '#F39C12',
          '#9B59B6',
          '#E74C3C'
        ],
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'right'
        }
      }
    }
  });
});



//pagination
document.addEventListener("DOMContentLoaded", () => {
  console.log("JS Loaded ✅");

  // ===== Pagination Function =====
  function setupPagination(tableId, paginationId, rowsPerPage = 6) {
    const table = document.getElementById(tableId);
    const pagination = document.getElementById(paginationId);

    if (!table || !pagination) return; // safety check

    const tbody = table.querySelector("tbody");
    if (!tbody) return;

    const rows = Array.from(tbody.querySelectorAll("tr"));
    const totalRows = rows.length;
    const totalPages = Math.ceil(totalRows / rowsPerPage);

    let currentPage = 1;

    function showPage(page) {
      currentPage = page;
      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;

      rows.forEach((row, index) => {
        row.style.display = index >= start && index < end ? "" : "none";
      });

      renderPagination();
    }

    function renderPagination() {
      pagination.innerHTML = "";

      // Previous
      const prev = document.createElement("li");
      prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
      const prevLink = document.createElement("a");
      prevLink.className = "page-link";
      prevLink.href = "#";
      prevLink.textContent = "Previous";
      prevLink.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage > 1) showPage(currentPage - 1);
      });
      prev.appendChild(prevLink);
      pagination.appendChild(prev);

      // Page numbers
      for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement("li");
        li.className = `page-item ${i === currentPage ? "active" : ""}`;
        const link = document.createElement("a");
        link.className = "page-link";
        link.href = "#";
        link.textContent = i;
        link.addEventListener("click", (e) => {
          e.preventDefault();
          showPage(i);
        });
        li.appendChild(link);
        pagination.appendChild(li);
      }

      // Next
      const next = document.createElement("li");
      next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
      const nextLink = document.createElement("a");
      nextLink.className = "page-link";
      nextLink.href = "#";
      nextLink.textContent = "Next";
      nextLink.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage < totalPages) showPage(currentPage + 1);
      });
      next.appendChild(nextLink);
      pagination.appendChild(next);
    }

    // Initialize
    showPage(1);
  }

  // ===== Initialize Pagination for All Tables =====
  setupPagination("productTable", "productPagination", 6);
  setupPagination("categoryTable", "categoryPagination", 6);
  setupPagination("customerTable", "customerPagination", 7);
  setupPagination("orderTable", "orderPagination", 7);
});



//category sidebar 
document.addEventListener("DOMContentLoaded", () => {
  const addCategoryBtn = document.getElementById("addCategoryBtn"); // your button ID
  const sidebar = document.getElementById("addCategorySidebar");
  const closeBtn = sidebar.querySelector(".close-categorySidebar");

  // Open sidebar
  addCategoryBtn.addEventListener("click", () => {
    sidebar.classList.add("show");
  });

  // Close sidebar
  closeBtn.addEventListener("click", () => {
    sidebar.classList.remove("show");
  });

  // Optional: close on clicking outside
  document.addEventListener("click", (e) => {
    if (!sidebar.contains(e.target) && e.target !== addCategoryBtn) {
      sidebar.classList.remove("show");
    }
  });

  // Prevent closing when clicking inside the sidebar
  sidebar.addEventListener("click", (e) => e.stopPropagation());
});



//customer sidebar
document.addEventListener("DOMContentLoaded", () => {
  const addCustomerBtn = document.getElementById("addCustomerBtn"); // your button ID
  const sidebar = document.getElementById("addCustomerSidebar");
  const closeBtn = sidebar.querySelector(".close-customerSidebar");


  // Open sidebar
  addCustomerBtn.addEventListener("click", () => {
    sidebar.classList.add("show");
  });

  // Close sidebar
  closeBtn.addEventListener("click", () => {
    sidebar.classList.remove("show");
  });

  // Optional: close on clicking outside
  document.addEventListener("click", (e) => {
    if (!sidebar.contains(e.target) && e.target !== addCustomerBtn) {
      sidebar.classList.remove("show");
    }
  });

  // Prevent closing when clicking inside the sidebar
  sidebar.addEventListener("click", (e) => e.stopPropagation());
});


//order details
window.addEventListener("DOMContentLoaded", function() {
  // Simple interactive bits: print, invoice (download placeholder), cancel
  const printBtn = document.getElementById('printBtn');
  const invoiceBtn = document.getElementById('invoiceBtn');
  const cancelBtn = document.getElementById('cancelBtn');

  if (printBtn) {
    printBtn.addEventListener('click', () => {
      window.print();
    });
  }

  if (invoiceBtn) {
    invoiceBtn.addEventListener('click', () => {
      // placeholder — you can replace with real invoice generation
      alert('Invoice download placeholder — integrate your invoice generator here.');
    });
  }

  if (cancelBtn) {
    cancelBtn.addEventListener('click', () => {
      const ok = confirm('Are you sure you want to cancel this order?');
      if (ok) {
        // placeholder action — replace with AJAX request to cancel order
        alert('Order cancelled (placeholder).');
        // update badge visually:
        document.querySelectorAll('.badge-status').forEach(b => {
          b.classList.remove('badge-delivered');
          b.classList.add('badge-cancelled');
          b.textContent = 'Cancelled';
        });
      }
    });
  }
});



//reports
document.addEventListener("DOMContentLoaded", () => {
  // Sales Overview Chart
  const salesOptions = {
    chart: { type: "area", height: 300, toolbar: { show: false } },
    series: [{ name: "Sales", data: [1200, 1800, 1600, 2400, 2200, 3000, 2800, 3500, 3700, 4000, 4200, 4800] }],
    xaxis: { categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"] },
    colors: ["#0d6efd"],
    fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1 } },
    dataLabels: { enabled: false },
    stroke: { curve: "smooth" },
  };
  new ApexCharts(document.querySelector("#salesChart"), salesOptions).render();

  // Category Pie Chart
  const categoryOptions = {
    chart: { type: "donut", height: 300 },
    labels: ["Electronics", "Fashion", "Home", "Beauty", "Sports"],
    series: [45, 25, 15, 10, 5],
    colors: ["#0d6efd", "#ffc107", "#dc3545", "#198754", "#6f42c1"],
    legend: { position: "bottom" },
  };
  new ApexCharts(document.querySelector("#categoryChart"), categoryOptions).render();
});



//settings
// Profile picture preview
document.getElementById('profileUpload').addEventListener('change', function(e){
  const file = e.target.files[0];
  if(file){
    document.getElementById('profilePreview').src = URL.createObjectURL(file);
  }
});
// Password toggle
document.getElementById('togglePass').addEventListener('click', function(){
  const input = document.getElementById('newPass');
  const icon = this.querySelector('i');
  if(input.type === 'password'){
    input.type = 'text';
    icon.classList.replace('bx-show', 'bx-hide');
  } else {
    input.type = 'password';
    icon.classList.replace('bx-hide', 'bx-show');
  }
});



//backup
document.addEventListener("DOMContentLoaded", () => {
  console.log("✅ Backup JS Loaded");

  // Create new backup
  document.getElementById("createBackupBtn")?.addEventListener("click", () => {
    alert("New backup created successfully (placeholder).");
  });

  // Auto backup settings
  document.getElementById("autoBackupBtn")?.addEventListener("click", () => {
    alert("Auto backup feature coming soon!");
  });

  // Delete button
  document.querySelectorAll(".btn-danger").forEach(btn => {
    btn.addEventListener("click", () => {
      if (confirm("Are you sure you want to delete this backup?")) {
        alert("Backup deleted (placeholder).");
      }
    });
  });

  // Restore button
  document.querySelectorAll(".btn-warning").forEach(btn => {
    btn.addEventListener("click", () => {
      new bootstrap.Modal(document.getElementById("restoreModal")).show();
    });
  });

  // Confirm restore
  document.getElementById("confirmRestoreBtn")?.addEventListener("click", () => {
    alert("Backup restored successfully (placeholder).");
    bootstrap.Modal.getInstance(document.getElementById("restoreModal")).hide();
  });
});