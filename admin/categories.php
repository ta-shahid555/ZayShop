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
            <h2 class="text-success mb-0 fw-bold" style="font-size: 30px !important;">Category Listing</h2>
            <div class="d-flex align-items-center gap-2">
              <div class="dt-search">
                <input type="search" class="form-control" placeholder="Search Category">
              </div>
              <button class="btn btn-success add-new" type="button">
                <i class="bx bx-plus me-1"></i>
                <span class="d-none d-sm-inline-block" id="addCategoryBtn">Add Category</span>
              </button>
              <!-- Right Sidebar -->
              <div id="addCategorySidebar" class="categorySidebar">
                <div class="categorySidebar-header">
                  <h5>Add New Category</h5>
                  <button type="button" class="close-categorySidebar">&times;</button>
                </div>
                <div class="categorySidebar-body">
                  <form id="addCategoryForm">
      
                    <!-- Category Name -->
                    <div class="mb-3">
                      <label for="categoryName" class="form-label">Category Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="categoryName" placeholder="Enter category name" required>
                    </div>

                    <!-- Slug -->
                    <div class="mb-3">
                      <label for="categorySlug" class="form-label">Slug</label>
                      <input type="text" class="form-control" id="categorySlug" placeholder="auto-generated or custom">
                    </div>

                    <!-- Parent Category -->
                    <div class="mb-3">
                      <label for="parentCategory" class="form-label">Parent Category</label>
                      <select id="parentCategory" class="form-select">
                        <option value="">-- None --</option>
                        <option value="electronics">Electronics</option>
                        <option value="fashion">Fashion</option>
                        <option value="home">Home & Living</option>
                      </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                      <label for="categoryDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="categoryDescription" rows="3" placeholder="Enter category description"></textarea>
                    </div>

                    <!-- Upload Image -->
                    <div class="mb-3">
                      <label for="categoryImage" class="form-label">Category Image</label>
                      <input class="form-control" type="file" id="categoryImage" accept="image/*">
                    </div>

                    <!-- Status Toggle -->
                    <div class="form-check form-switch mb-3">
                      <input class="form-check-input" type="checkbox" id="categoryStatus" checked>
                      <label class="form-check-label" for="categoryStatus">Active</label>
                    </div>

                    <hr>

                    <!-- SEO Section -->
                    <h6 class="my-2">SEO Details</h6>

                    <div class="mb-3">
                      <label for="metaTitle" class="form-label">Meta Title</label>
                      <input type="text" class="form-control" id="metaTitle" placeholder="Meta title for SEO">
                    </div>

                    <div class="mb-3">
                      <label for="metaDescription" class="form-label">Meta Description</label>
                      <textarea class="form-control" id="metaDescription" rows="2" placeholder="Short description for SEO"></textarea>
                    </div>

                    <div class="mb-3">
                      <label for="metaKeywords" class="form-label">Meta Keywords</label>
                      <input type="text" class="form-control" id="metaKeywords" placeholder="keyword1, keyword2, keyword3">
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                      <button type="submit" class="btn btn-success">Save Category</button>
                      <button type="button" class="btn gray_btn close-sidebar">Cancel</button>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle" id="categoryTable">
              <thead class="table-light">
                <tr>
                  <th scope="col">S.No</th>
                  <th scope="col">Categories</th>
                  <th scope="col">Total Products</th>
                  <th scope="col">Total Earning</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/clothing/60/60" class="rounded me-2" alt="Clothing">
                      <span>Clothing</span>
                    </div>
                  </td>
                  <td>120</td>
                  <td>$12,500</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/electronics/60/60" class="rounded me-2" alt="Electronics">
                      <span>Electronics</span>
                    </div>
                  </td>
                  <td>85</td>
                  <td>$20,800</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/accessories/60/60" class="rounded me-2" alt="Accessories">
                      <span>Accessories</span>
                    </div>
                  </td>
                  <td>60</td>
                  <td>$5,750</td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/bags/60/60" class="rounded me-2" alt="Bags">
                      <span>Bags</span>
                    </div>
                  </td>
                  <td>40</td>
                  <td>$4,300</td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/footwear/60/60" class="rounded me-2" alt="Footwear">
                      <span>Footwear</span>
                    </div>
                  </td>
                  <td>75</td>
                  <td>$9,120</td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/watches/60/60" class="rounded me-2" alt="Watches">
                      <span>Watches</span>
                    </div>
                  </td>
                  <td>50</td>
                  <td>$14,600</td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/home/60/60" class="rounded me-2" alt="Home Decor">
                      <span>Home Decor</span>
                    </div>
                  </td>
                  <td>90</td>
                  <td>$7,800</td>
                </tr>
                <tr>
                  <td>8</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/beauty/60/60" class="rounded me-2" alt="Beauty">
                      <span>Beauty & Personal Care</span>
                    </div>
                  </td>
                  <td>70</td>
                  <td>$11,200</td>
                </tr>
                <tr>
                  <td>9</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/sports/60/60" class="rounded me-2" alt="Sports">
                      <span>Sports</span>
                    </div>
                  </td>
                  <td>55</td>
                  <td>$8,900</td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://picsum.photos/seed/kids/60/60" class="rounded me-2" alt="Kids">
                      <span>Kids</span>
                    </div>
                  </td>
                  <td>65</td>
                  <td>$6,300</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav>
            <ul class="pagination justify-content-center" id="categoryPagination"></ul>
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
