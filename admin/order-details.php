<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include 'includes/head-links.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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

      <main>
        <div class="container my-4">
          <div class="page-container">

            <!-- Title -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
              <div class="d-flex flex-column justify-content-center">
                <div class="mb-1">
                  <span class="h5">Order #32543</span>
                  <span class="badge bg-success me-1 ms-2">Paid</span>
                  <span class="badge bg-info">Ready to Pickup</span>
                </div>
                <p class="mb-0">Aug 17, <span id="orderYear">2025</span>, 5:48 (ET)</p>
              </div>

              <!-- Actions -->
              <div class="d-flex align-items-center gap-2">
                <button id="printBtn" class="btn btn-success btn-sm">
                  <i class='bx bx-printer'></i> Print
                </button>
                <button id="invoiceBtn" class="btn tp_btn btn-sm">
                  <i class='bx bx-file'></i> Invoice
                </button>
                <button id="cancelBtn" class="btn btn-outline-secondary btn-sm">
                  <i class='bx bx-x'></i> Cancel
                </button>
              </div>
            </div>

            <!-- MAIN GRID -->
            <div class="row g-4">

              <!-- LEFT COLUMN -->
              <div class="col-12 col-lg-8">

                <!-- Products Card -->
                <div class="card custom mb-3 shadow-sm">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                      <h5 class="mb-0">Products</h5>
                      <div class="small-muted">Items in this order</div>
                    </div>
                    <div class="muted-sm">
                      Order status:
                      <span class="badge badge-status badge-delivered ms-2">Delivered</span>
                    </div>
                  </div>

                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-borderless align-middle mb-0">
                        <thead>
                          <tr class="small-muted">
                            <th style="min-width: 320px;">Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Item 1 -->
                          <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                <img src="https://picsum.photos/seed/oneplus10/120/120" class="product-img me-3" alt="Oneplus 10">
                                <div>
                                  <div class="product-name">Oneplus 10</div>
                                  <div class="muted-sm">Storage: 128GB • Color: Black</div>
                                </div>
                              </div>
                            </td>
                            <td class="text-end">$896</td>
                            <td class="text-center">3</td>
                            <td class="text-end">$2,688</td>
                          </tr>

                          <!-- Item 2 -->
                          <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                <img src="https://picsum.photos/seed/nikejordan/120/120" class="product-img me-3" alt="Nike Jordan">
                                <div>
                                  <div class="product-name">Nike Jordan</div>
                                  <div class="muted-sm">Size: 8UK • Color: White</div>
                                </div>
                              </div>
                            </td>
                            <td class="text-end">$392</td>
                            <td class="text-center">1</td>
                            <td class="text-end">$392</td>
                          </tr>

                          <!-- Item 3 -->
                          <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                <img src="https://picsum.photos/seed/woodenchair/120/120" class="product-img me-3" alt="Wooden Chair">
                                <div>
                                  <div class="product-name">Wooden Chair</div>
                                  <div class="muted-sm">Material: Wooden • Finish: Oak</div>
                                </div>
                              </div>
                            </td>
                            <td class="text-end">$841</td>
                            <td class="text-center">2</td>
                            <td class="text-end">$1,682</td>
                          </tr>

                          <!-- Item 4 -->
                          <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                <img src="https://picsum.photos/seed/facecream/120/120" class="product-img me-3" alt="Face cream">
                                <div>
                                  <div class="product-name">Face Cream</div>
                                  <div class="muted-sm">Gender: Women • 50ml</div>
                                </div>
                              </div>
                            </td>
                            <td class="text-end">$813</td>
                            <td class="text-center">2</td>
                            <td class="text-end">$1,626</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <!-- Summary -->
                    <div class="d-flex flex-column flex-md-row justify-content-end gap-3 mt-3">
                      <div class="summary-box" style="max-width:360px;">
                        <div class="summary-row">
                          <div class="muted-sm">Subtotal</div>
                          <div>$2,093</div>
                        </div>
                        <div class="summary-row">
                          <div class="muted-sm">Discount</div>
                          <div>-$2</div>
                        </div>
                        <div class="summary-row">
                          <div class="muted-sm">Tax</div>
                          <div>$28</div>
                        </div>
                        <div class="summary-row total">
                          <div>Total</div>
                          <div>$2,119</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Shipping Activity -->
                <div class="card custom mb-3 shadow-sm">
                  <div class="card-header">
                    <h5 class="mb-0">Shipping Activity</h5>
                  </div>
                  <div class="card-body">
                    <ul class="timeline">
                      <li>
                        <div class="point"></div>
                        <div class="event">
                          <div class="d-flex justify-content-between align-items-start">
                            <div>
                              <strong>Order was placed</strong>
                              <div class="muted-sm">Order ID: #32543</div>
                            </div>
                            <div class="muted-sm">Tue • 11:29 AM</div>
                          </div>
                          <div class="mt-2 muted-sm">Your order has been placed successfully.</div>
                        </div>
                      </li>
                      <li>
                        <div class="point"></div>
                        <div class="event">
                          <div class="d-flex justify-content-between align-items-start">
                            <div><strong>Pick-up</strong></div>
                            <div class="muted-sm">Wed • 11:29 AM</div>
                          </div>
                          <div class="mt-2 muted-sm">Pick-up scheduled with courier.</div>
                        </div>
                      </li>
                      <li>
                        <div class="point"></div>
                        <div class="event">
                          <div class="d-flex justify-content-between align-items-start">
                            <div><strong>Dispatched</strong></div>
                            <div class="muted-sm">Thu • 11:29 AM</div>
                          </div>
                          <div class="mt-2 muted-sm">Item has been picked up by courier.</div>
                        </div>
                      </li>
                      <li>
                        <div class="point"></div>
                        <div class="event">
                          <div class="d-flex justify-content-between align-items-start">
                            <div><strong>Package arrived</strong></div>
                            <div class="muted-sm">Sat • 3:20 PM</div>
                          </div>
                          <div class="mt-2 muted-sm">Package arrived at sorting facility.</div>
                        </div>
                      </li>
                      <li>
                        <div class="point bg-muted"></div>
                        <div class="event">
                          <div class="d-flex justify-content-between align-items-start">
                            <div><strong>Delivery</strong></div>
                            <div class="muted-sm">Expected: Tomorrow</div>
                          </div>
                          <div class="mt-2 muted-sm">Package will be delivered by tomorrow.</div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <!-- RIGHT COLUMN -->
              <div class="col-12 col-lg-4">
  
                <!-- Customer Card -->
                <div class="card custom mb-3 shadow-sm">
                  <div class="card-header">
                    <h5 class="mb-0">Customer Details</h5>
                  </div>
                  <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                      <img src="https://picsum.photos/seed/avatar1/120/120" alt="avatar" class="rounded-circle" style="width:64px;height:64px;object-fit:cover;">
                      <div>
                        <div class="product-name mb-0">Shamus Tuttle</div>
                        <div class="muted-sm">Customer ID: #58909</div>
                      </div>
                    </div>

                    <div class="muted-sm mb-2"><strong>Contact</strong></div>
                    <div class="mb-2">
                      Email: <br>
                      <a href="mailto:Shamus889@yahoo.com">Shamus889@yahoo.com</a>
                    </div>
                    <div class="mb-3">Mobile: <br>+1 (609) 972-22-22</div>

                    <div class="d-flex gap-2">
                      <button class="btn btn-success btn-sm w-100" data-bs-toggle="modal" data-bs-target="#editUser">Edit Info</button>
                    </div>
                  </div>
                </div>

                <!-- Shipping Address -->
                <div class="card custom mb-3 shadow-sm">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Shipping Address</h6>
                    <a href="javascript:void(0)" class="small-muted" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a>
                  </div>
                  <div class="card-body">
                    <div class="muted-sm">
                      45 Roker Terrace<br>
                      Latheronwheel<br>
                      KW5 8NW, London<br>
                      UK
                    </div>
                  </div>
                </div>

                <!-- Billing Address -->
                <div class="card custom mb-3 shadow-sm">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Billing Address</h6>
                    <a href="javascript:void(0)" class="small-muted" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a>
                  </div>
                  <div class="card-body">
                    <div class="muted-sm mb-3">
                      45 Roker Terrace<br>
                      Latheronwheel<br>
                      KW5 8NW, London<br>
                      UK
                    </div>
                    <div><strong>Mastercard</strong></div>
                    <div class="muted-sm">Card Number: ******4291</div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          
          <!-- Edit User Modal (clean & minimal) -->
          <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered shadow-sm">
              <div class="modal-content">
                <div class="modal-header border-0">
                  <h5 class="modal-title">Edit User Information</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form id="editUserForm" onsubmit="return false;">
                    <div class="row g-3">
                      <div class="col-12 col-md-6">
                        <label class="form-label">First Name</label>
                        <input class="form-control" value="Shamus">
                      </div>
                      <div class="col-12 col-md-6">
                        <label class="form-label">Last Name</label>
                        <input class="form-control" value="Tuttle">
                      </div>

                      <div class="col-12 col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" value="Shamus889@yahoo.com">
                      </div>
                      <div class="col-12 col-md-6">
                        <label class="form-label">Mobile</label>
                        <input class="form-control" value="+1 (609) 972-22-22">
                      </div>

                      <div class="col-12 text-end">
                        <button class="btn btn-success">Save</button>
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Add New Address Modal (clean) -->
          <div class="modal fade" id="addNewAddress" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered shadow-sm">
              <div class="modal-content">
                <div class="modal-header border-0">
                  <h5 class="modal-title">Add / Edit Address</h5>
                  <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <form id="addressForm" onsubmit="return false;">
                    <div class="row g-3">
                      <div class="col-12 col-md-6">
                        <label class="form-label">First Name</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12 col-md-6">
                        <label class="form-label">Last Name</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12">
                        <label class="form-label">Address line 1</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12">
                        <label class="form-label">Address line 2</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12 col-md-4">
                        <label class="form-label">City</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12 col-md-4">
                        <label class="form-label">State</label>
                        <input class="form-control" />
                      </div>
                      <div class="col-12 col-md-4">
                        <label class="form-label">Zip</label>
                        <input class="form-control" />
                      </div>

                      <div class="col-12 text-end">
                        <button class="btn btn-success">Save</button>
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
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
