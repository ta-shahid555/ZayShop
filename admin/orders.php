<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include 'includes/head-links.php'; ?>
  </head>
  <body>
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class=" mainContent">
      <nav class="app-header navbar navbar-expand bg-body">
        <?php include 'includes/navbar.php'; ?>
      </nav>
        
      <main>
        
        <div class="container my-4">

          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
              <div class="row gy-4 gx-3">
      
                <!-- Pending Payment -->
                <div class="col-sm-6 col-lg-3">
                  <div class="d-flex justify-content-between align-items-center p-3 rounded-3 border-end hover-card">
                    <div>
                      <h4 class="mb-1 fw-bold text-warning">56</h4>
                      <p class="text-muted mb-0 fw-semibold">Pending Payment</p>
                    </div>
                    <span class="avatar bg-label-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                      <i class="bx bx-calendar text-warning fs-4"></i>
                    </span>
                  </div>
                </div>

                <!-- Completed -->
                <div class="col-sm-6 col-lg-3">
                  <div class="d-flex justify-content-between align-items-center p-3 rounded-3 border-end hover-card">
                    <div>
                      <h4 class="mb-1 fw-bold text-success">12,689</h4>
                      <p class="text-muted mb-0 fw-semibold">Completed</p>
                    </div>
                    <span class="avatar bg-label-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                      <i class="bx bx-check-double text-success fs-4"></i>
                    </span>
                  </div>
                </div>

                <!-- Refunded -->
                <div class="col-sm-6 col-lg-3">
                  <div class="d-flex justify-content-between align-items-center p-3 rounded-3 border-end hover-card">
                    <div>
                      <h4 class="mb-1 fw-bold text-info">124</h4>
                      <p class="text-muted mb-0 fw-semibold">Refunded</p>
                    </div>
                    <span class="avatar bg-label-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                      <i class="bx bx-wallet text-info fs-4"></i>
                    </span>
                  </div>
                </div>

                <!-- Failed -->
                <div class="col-sm-6 col-lg-3">
                  <div class="d-flex justify-content-between align-items-center p-3 rounded-3 hover-card">
                    <div>
                      <h4 class="mb-1 fw-bold text-danger">32</h4>
                      <p class="text-muted mb-0 fw-semibold">Failed</p>
                    </div>
                    <span class="avatar bg-label-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                      <i class="bx bx-error-alt text-danger fs-4"></i>
                    </span>
                  </div>
                </div>

               </div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
            <h2 class="text-success mb-0 fw-bold" style="font-size: 30px !important;">Order Listing</h2>
            <div class="d-flex align-items-center gap-2">
              <div class="dt-search">
                <input type="search" class="form-control" placeholder="Search Order">
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-striped align-middle" id="orderTable">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Order</th>
                  <th>Date</th>
                  <th>Customer</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Order 1 -->
                <tr>
                  <td>#1001</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shoes1/60/60" class="rounded me-3" alt="Running Shoes">
                      <div>
                        <h6 class="mb-0 fw-semibold">Running Shoes</h6>
                        <small class="text-muted">Footwear</small>
                      </div>
                    </div>
                  </td>
                  <td>2025-10-08</td>
                  <td>Ali Raza</td>
                  <td><span class="badge text-success">Paid</span></td>
                  <td><span class="badge bg-success">Delivered</span></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-icon tp_btn" title="View"><i class="bx bx-show"></i></button>
                      <button class="btn btn-sm btn-icon btn-outline-secondary" title="Delete"><i class="bx bx-trash"></i></button>
                    </div>
                  </td>
                </tr>

                <!-- Order 2 -->
                <tr>
                  <td>#1002</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shoes2/60/60" class="rounded me-3" alt="Sneakers">
                      <div>
                        <h6 class="mb-0 fw-semibold">Sneakers</h6>
                        <small class="text-muted">Footwear</small>
                      </div>
                    </div>
                  </td>
                  <td>2025-10-07</td>
                  <td>Fatima Noor</td>
                  <td><span class="badge text-warning">Pending</span></td>
                  <td><span class="badge bg-warning">Processing</span></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-icon tp_btn"><i class="bx bx-show"></i></button>
                      <button class="btn btn-sm btn-icon btn-outline-secondary"><i class="bx bx-trash"></i></button>
                    </div>
                  </td>
                </tr>

                <!-- Order 3 -->
                <tr>
                  <td>#1003</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shirt1/60/60" class="rounded me-3" alt="Casual Shirt">
                      <div>
                        <h6 class="mb-0 fw-semibold">Casual Shirt</h6>
                        <small class="text-muted">Clothing</small>
                      </div>
                    </div>
                  </td>
                  <td>2025-10-05</td>
                  <td>Hamza Khan</td>
                  <td><span class="badge text-success">Paid</span></td>
                  <td><span class="badge bg-success">Delivered</span></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-icon tp_btn"><i class="bx bx-show"></i></button>
                      <button class="btn btn-sm btn-icon btn-outline-secondary"><i class="bx bx-trash"></i></button>
                    </div>
                  </td>
                </tr>

                <!-- Order 4 -->
                <tr>
                  <td>#1004</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/watch1/60/60" class="rounded me-3" alt="Luxury Watch">
                      <div>
                        <h6 class="mb-0 fw-semibold">Luxury Watch</h6>
                        <small class="text-muted">Accessories</small>
                      </div>
                    </div>
                  </td>
                  <td>2025-10-03</td>
                  <td>Hina Malik</td>
                  <td><span class="badge zay-red">Failed</span></td>
                  <td><span class="badge bg-danger">Cancelled</span></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-icon tp_btn"><i class="bx bx-show"></i></button>
                      <button class="btn btn-sm btn-icon btn-outline-secondary"><i class="bx bx-trash"></i></button>
                    </div>
                  </td>
                </tr>

                <!-- Order 5 -->
                <tr>
                  <td>#1005</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/bag1/60/60" class="rounded me-3" alt="Leather Bag">
                      <div>
                        <h6 class="mb-0 fw-semibold">Leather Bag</h6>
                        <small class="text-muted">Bags</small>
                      </div>
                    </div>
                  </td>
                  <td>2025-10-02</td>
                  <td>Ahmed Bilal</td>
                  <td><span class="badge text-success">Paid</span></td>
                  <td><span class="badge bg-info">Shipped</span></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-icon tp_btn"><i class="bx bx-show"></i></button>
                      <button class="btn btn-sm btn-icon btn-outline-secondary"><i class="bx bx-trash"></i></button>
                    </div>
                  </td>
                </tr>

              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav>
            <ul class="pagination justify-content-center" id="orderPagination"></ul>
          </nav>
        </div>
      </main>

      <footer class="footer">
        <?php include 'includes/footer.php'; ?>
      </footer>
    </div>

    <?php include 'includes/foot-links.php'; ?>
  </body>
</html>
