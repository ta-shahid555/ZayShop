<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include 'includes/head-links.php'; ?>
  </head>

  <body>
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="mainContent">

      <!-- Navbar -->
      <nav class="app-header navbar navbar-expand bg-body">
        <?php include 'includes/navbar.php'; ?>
      </nav>

      <main class="p-4">
        <div class="container-fluid">
          <h2 class="fw-bold mb-4">Dashboard Reports</h2>

          <!-- Summary Cards -->
          <div class="row g-4 mb-4">
            <div class="col-md-3">
              <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                  <h5 class="text-muted">Total Sales</h5>
                  <h2 class="fw-bold">$12,540</h2>
                  <p class="text-success mb-0">+15% from last month</p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                  <h5 class="text-muted">Orders</h5>
                  <h2 class="fw-bold">1,248</h2>
                  <p class="text-primary mb-0">+5% this week</p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                  <h5 class="text-muted">Customers</h5>
                  <h2 class="fw-bold">932</h2>
                  <p class="text-warning mb-0">+2.3% growth</p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                  <h5 class="text-muted">Revenue</h5>
                  <h2 class="fw-bold">$24,680</h2>
                  <p class="text-danger mb-0">-3% this quarter</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Charts Row -->
          <div class="row g-4">
            <div class="col-lg-8">
              <div class="card shadow-sm">
                <div class="card-header bg-transparent fw-bold">Monthly Sales Overview</div>
                <div class="card-body">
                  <div id="salesChart"></div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card shadow-sm">
                <div class="card-header bg-transparent fw-bold">Top Categories</div>
                <div class="card-body">
                  <div id="categoryChart"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Table Section -->
          <div class="card shadow-sm mt-4">
            <div class="card-header bg-transparent fw-bold">Top Selling Products</div>
            <div class="card-body table-responsive">
              <table class="table align-middle">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td><td>Wireless Headphones</td><td>520</td><td>$4,320</td><td><span class="badge bg-success">Best Seller</span></td>
                  </tr>
                  <tr>
                    <td>2</td><td>Smart Watch</td><td>410</td><td>$3,850</td><td><span class="badge bg-primary">Hot</span></td>
                  </tr>
                  <tr>
                    <td>3</td><td>Bluetooth Speaker</td><td>380</td><td>$2,940</td><td><span class="badge bg-warning text-dark">Trending</span></td>
                  </tr>
                  <tr>
                    <td>4</td><td>Gaming Mouse</td><td>300</td><td>$2,150</td><td><span class="badge bg-danger">Low Stock</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </main>

      <!-- Footer -->
      <footer class="footer">
        <?php include 'includes/footer.php'; ?>
      </footer>

    </div>

    <?php include 'includes/foot-links.php'; ?>
  </body>
</html>
