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
            <h2 class="text-success mb-0 fw-bold" style="font-size: 30px !important;">Product Listing</h2>
            <div class="d-flex align-items-center gap-2">
              <div class="dt-search">
                <input type="search" class="form-control" placeholder="Search Product">
              </div>
              <a class="btn btn-success add-new" href="add-products.php">
                <i class="bx bx-plus me-1"></i>
                <span class="d-none d-sm-inline-block">Add Product</span>
              </a>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-striped align-middle" id="productTable">
              <thead class="table-head">
                <tr>
                  <th scope="col">S.No</th>
                  <th scope="col">Products</th>
                  <th scope="col">Category</th>
                  <th scope="col">Stock</th>
                  <th scope="col">Quantity</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shoes1/80/80" class="product-img me-2" alt="Running Shoes">
                      Running Shoes
                    </div>
                  </td>
                  <td>Footwear</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>120</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shoes2/80/80" class="product-img me-2" alt="Sneakers">
                      Sneakers
                    </div>
                  </td>
                  <td>Footwear</td>
                  <td><span class="badge bg-warning">Low Stock</span></td>
                  <td>15</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/shirt1/80/80" class="product-img me-2" alt="Casual Shirt">
                      Casual Shirt
                    </div>
                  </td>
                  <td>Clothing</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>60</td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/watch1/80/80" class="product-img me-2" alt="Luxury Watch">
                      Luxury Watch
                    </div>
                  </td>
                  <td>Accessories</td>
                  <td><span class="badge bg-danger">Out of Stock</span></td>
                  <td>0</td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/bag1/80/80" class="product-img me-2" alt="Leather Bag">
                      Leather Bag
                    </div>
                  </td>
                  <td>Bags</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>40</td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/glasses1/80/80" class="product-img me-2" alt="Sunglasses">
                      Sunglasses
                    </div>
                  </td>
                  <td>Accessories</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>75</td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/headphones1/80/80" class="product-img me-2" alt="Wireless Headphones">
                      Wireless Headphones
                    </div>
                  </td>
                  <td>Electronics</td>
                  <td><span class="badge bg-warning">Low Stock</span></td>
                  <td>8</td>
                </tr>
                <tr>
                  <td>8</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/cap1/80/80" class="product-img me-2" alt="Baseball Cap">
                      Baseball Cap
                    </div>
                  </td>
                  <td>Accessories</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>100</td>
                </tr>
                <tr>
                  <td>9</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/jacket1/80/80" class="product-img me-2" alt="Winter Jacket">
                      Winter Jacket
                    </div>
                  </td>
                  <td>Clothing</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>30</td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/pants1/80/80" class="product-img me-2" alt="Denim Jeans">
                      Denim Jeans
                    </div>
                  </td>
                  <td>Clothing</td>
                  <td><span class="badge bg-success">In Stock</span></td>
                  <td>90</td>
                </tr>
          
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav>
            <ul class="pagination justify-content-center" id="productPagination"></ul>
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
