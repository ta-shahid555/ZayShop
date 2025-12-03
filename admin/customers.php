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
          <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
            <h2 class="text-success mb-0 fw-bold" style="font-size: 30px !important;">Customer Listing</h2>
            <div class="d-flex align-items-center gap-2">
              <div class="dt-search">
                <input type="search" class="form-control" placeholder="Search Customer">
              </div>
              <button class="btn btn-success add-new" type="button">
                <i class="bx bx-plus me-1"></i>
                <span class="d-none d-sm-inline-block" id="addCustomerBtn">Add Customer</span>
              </button>
              <!-- Right Sidebar -->
              <div id="addCustomerSidebar" class="customerSidebar">
                <div class="customerSidebar-header">
                  <h5>Add New Customer</h5>
                  <button type="button" class="close-customerSidebar">&times;</button>
                </div>
                <div class="customerSidebar-body">
                  <form id="addCustomerForm">

                    <!-- Basic Information -->
                    <h6 class="my-2">Basic Information</h6>

                    <!-- Customer Name -->
                    <div class="mb-3">
                      <label for="customerName" class="form-label">Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="customerName" placeholder="John Doe" required>
                    </div>

                    <!-- Customer Email -->
                    <div class="mb-3">
                      <label for="customerName" class="form-label">Email <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="customerEmail" placeholder="john.dae@gmail.com" required>
                    </div>

                    <!-- Customer Mobile Number -->
                    <div class="mb-3">
                      <label for="customerMobile" class="form-label">Mobile</label>
                      <input type="text" class="form-control" id="customerMobile" placeholder="+(123) 465-7890" required>
                    </div>

                    <!-- Shipping Information -->
                    <h6 class="my-2">Shipping Information</h6>

                    <!-- Address Line 1 -->
                    <div class="mb-3">
                      <label for="addressLine1" class="form-label">Address Line 1</label>
                      <input type="text" class="form-control" id="addressLine1" placeholder="45 Roker Terrace">
                    </div>

                    <!-- Address Line 2 -->
                    <div class="mb-3">
                      <label for="addressLine2" class="form-label">Address Line 2</label>
                      <input type="text" class="form-control" id="addressLine2" placeholder="">
                    </div>

                    <!-- Town -->
                    <div class="mb-3">
                      <label for="town" class="form-label">Town</label>
                      <input type="text" class="form-control" id="town" placeholder="New York">
                    </div>

                    <!-- State / Province -->
                    <div class="mb-3">
                      <label for="state_province" class="form-label">State / Province</label>
                      <input type="text" class="form-control" id="state_province" placeholder="Southern tip">
                    </div>

                    <!-- Post Code -->
                    <div class="mb-3">
                      <label for="postCode" class="form-label">Post Code</label>
                      <input type="text" class="form-control" id="postCode" placeholder="734990">
                    </div>

                    <!-- Country -->
                    <div class="mb-3">
                      <label for="country" class="form-label">Country</label>
                      <select id="country" class="form-select">
                        <option value="">United States</option>
                        <option value="electronics">Australia</option>
                        <option value="fashion">Bangladesh</option>
                        <option value="home">Belarus</option>
                        <option value="home">Brazil</option>
                        <option value="home">Canada</option>
                      </select>
                    </div>

                    <hr>

                    <div class="my-3">
                      <div class="form-check form-switch">
                        <label class="form-check-label"><strong>Use as a billing address?</strong></label>
                        <input class="form-check-input" type="checkbox" checked="">
                      </div>
                      <p>If you need more info, please check budget.</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                      <button type="submit" class="btn btn-success">Save Contact</button>
                      <button type="button" class="btn gray_btn close-sidebar">Cancel</button>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle" id="customerTable">
              <thead class="table-light">
                <tr>
                  <th scope="col">S.No</th>
                  <th scope="col">Customer</th>
                  <th scope="col">Customer ID</th>
                  <th scope="col">Country</th>
                  <th scope="col">Order</th>
                  <th scope="col">Total Spent</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=1" class="rounded-circle me-2" width="40" height="40">
                      <span>Daniel Afaq</span>
                    </div>
                  </td>
                  <td>CUST-001</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/us.png" class="me-2"> USA
                    </div>
                  </td>
                  <td>12</td>
                  <td>$1,200</td>
                </tr>

                <tr>
                  <td>2</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=2" class="rounded-circle me-2" width="40" height="40">
                      <span>Jane Smith</span>
                    </div>
                  </td>
                  <td>CUST-002</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/gb.png" class="me-2"> UK
                    </div>
                  </td>
                  <td>8</td>
                  <td>$950</td>
                </tr>

                <tr>
                  <td>3</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=3" class="rounded-circle me-2" width="40" height="40">
                      <span>Ali Khan</span>
                    </div>
                  </td>
                  <td>CUST-003</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/pk.png" class="me-2"> Pakistan
                    </div>
                  </td>
                  <td>15</td>
                  <td>$2,300</td>
                </tr>

                <tr>
                  <td>4</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=4" class="rounded-circle me-2" width="40" height="40">
                      <span>Maria Garcia</span>
                    </div>
                  </td>
                  <td>CUST-004</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/es.png" class="me-2"> Spain
                    </div>
                  </td>
                  <td>10</td>
                  <td>$1,050</td>
                </tr>

                <tr>
                  <td>5</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=5" class="rounded-circle me-2" width="40" height="40">
                      <span>Sakura Tanaka</span>
                    </div>
                  </td>
                  <td>CUST-005</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/jp.png" class="me-2"> Japan
                    </div>
                  </td>
                  <td>20</td>
                  <td>$3,800</td>
                </tr>

                <tr>
                  <td>6</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=6" class="rounded-circle me-2" width="40" height="40">
                      <span>Michael Brown</span>
                    </div>
                  </td>
                  <td>CUST-006</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/ca.png" class="me-2"> Canada
                    </div>
                  </td>
                  <td>7</td>
                  <td>$670</td>
                </tr>

                <tr>
                  <td>7</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=7" class="rounded-circle me-2" width="40" height="40">
                      <span>Linda Wong</span>
                    </div>
                  </td>
                  <td>CUST-007</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/cn.png" class="me-2"> China
                    </div>
                  </td>
                  <td>9</td>
                  <td>$1,480</td>
                </tr>

                <tr>
                  <td>8</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=8" class="rounded-circle me-2" width="40" height="40">
                      <span>David Miller</span>
                    </div>
                  </td>
                  <td>CUST-008</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/au.png" class="me-2"> Australia
                    </div>
                  </td>
                  <td>5</td>
                  <td>$850</td>
                </tr>

                <tr>
                  <td>9</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=9" class="rounded-circle me-2" width="40" height="40">
                      <span>Emma Johnson</span>
                    </div>
                  </td>
                  <td>CUST-009</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/de.png" class="me-2"> Germany
                    </div>
                  </td>
                  <td>14</td>
                  <td>$2,750</td>
                </tr>

                <tr>
                  <td>10</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=10" class="rounded-circle me-2" width="40" height="40">
                      <span>Omar Farooq</span>
                    </div>
                  </td>
                  <td>CUST-010</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/ae.png" class="me-2"> UAE
                    </div>
                  </td>
                  <td>11</td>
                  <td>$1,900</td>
                </tr>

                <tr>
                  <td>11</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=11" class="rounded-circle me-2" width="40" height="40">
                      <span>Fatima Noor</span>
                    </div>
                  </td>
                  <td>CUST-011</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/sa.png" class="me-2"> Saudi Arabia
                    </div>
                  </td>
                  <td>6</td>
                  <td>$1,150</td>
                </tr>

                <tr>
                  <td>12</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://i.pravatar.cc/40?img=12" class="rounded-circle me-2" width="40" height="40">
                      <span>Lucas Rossi</span>
                    </div>
                  </td>
                  <td>CUST-012</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://flagcdn.com/w20/it.png" class="me-2"> Italy
                    </div>
                  </td>
                  <td>13</td>
                  <td>$2,200</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav>
            <ul class="pagination justify-content-center" id="customerPagination"></ul>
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