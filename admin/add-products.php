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
        <!-- Top Bar -->
        <div class="bg-white px-3 py-4 d-flex justify-around">
          <h2 class="text-success mb-0 fw-bold" style="font-size: 30px !important;">Add a new Product</h2>
          <div class="ms-auto">
            <button class="btn gray_btn me-2">Discard</button>
            <button class="btn tp_btn me-2">Save draft</button>
            <button class="btn btn-success">Publish product</button>
          </div>
        </div>

        <!-- Content -->
        <div class="container-fluid py-3">
          <div class="row g-4 d-flex">
            <div class="col-lg-8">  
              <!-- Product Information Card -->
              <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Product Information</h5>
                </div>
                <div class="card-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label">Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" placeholder="iPhone 14 Pro" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">SKU</label>
                      <input type="text" class="form-control" placeholder="SKU123">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Barcode</label>
                      <input type="text" class="form-control" placeholder="012345678901">
                    </div>
                  </div>
                  <div class="row mt-3">
                    <div class="col-12">
                      <label class="form-label">Description</label>
                      <textarea class="form-control" rows="4" placeholder="Enter product description..."></textarea>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Product Image Card -->
              <div class="card mb-4 shadow-sm">
                <div class="card-header">
                  <h5 class="mb-0"><i class="bi bi-image me-2"></i>Product Image</h5>
                </div>
                <div class="card-body">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <label class="form-label">Add Media</label>
                      <div class="image-dropzone" id="dropZone" onclick="document.getElementById('imageUpload').click()">
                        <i class="bi bi-cloud-upload text-muted fs-1 mb-2 d-block"></i>
                        <p class="mb-1">Drop images here or click to browse</p>
                        <small class="text-muted">Supports: PNG, JPG, GIF up to 10MB</small>
                        <input type="file" id="imageUpload" class="d-none" accept="image/*" multiple onchange="handleImageUpload(event)">
                      </div>
                      <div id="imagePreviewContainer" class="mt-3"></div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">From URL</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                        <input type="url" class="form-control" placeholder="https://example.com/image.jpg">
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Variants Card -->
              <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0"><i class="bi bi-grid-3x3 me-2"></i>Variants</h5>
                  <button class="btn tp_btn btn-sm" onclick="addVariant()">
                    <i class="bi bi-plus"></i> Add Another Option
                  </button>
                </div>
                <div class="card-body">
                  <div id="variantsContainer">
                    <div class="variant-row">
                      <div class="row align-items-end g-3">
                        <div class="col-md-3">
                          <label class="form-label">Option Name</label>
                          <select class="form-select">
                            <option>Size</option>
                            <option>Color</option>
                            <option>Weight</option>
                            <option>Smell</option>
                          </select>
                        </div>
                        <div class="col-md-8">
                          <label class="form-label">Values</label>
                          <input type="text" class="form-control" placeholder="S,M,L (comma separated)">
                        </div>
                        <div class="col-md-1">
                          <button class="btn btn-outline-secondary btn-sm" onclick="removeVariant(this)">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="notVisible">
                    <label class="form-check-label" for="notVisible">Not visible individually</label>
                  </div>
                </div>
              </div>

              <!-- Inventory -->
              <div class="form-section">
                <div class="card">
                  <div class="card-header">
                    <h5>Inventory</h5>
                    <ul class="nav nav-tabs mt-2" id="inventoryTabs" role="tablist">
                      <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="restock-tab" data-bs-toggle="tab" data-bs-target="#restock" type="button">Restock</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button">Shipping</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" id="global-tab" data-bs-toggle="tab" data-bs-target="#global" type="button">Global Delivery</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" id="attributes-tab" data-bs-toggle="tab" data-bs-target="#attributes" type="button">Attributes</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced" type="button">Advanced</button>
                      </li>
                    </ul>
                  </div>
                  <div class="card-body">
                    <div class="tab-content" id="inventoryTabContent">
                      <!-- Restock Tab -->
                      <div class="tab-pane fade show active p-3" id="restock" role="tabpanel">
                        <p>Current stock: 54 in stock, 390 in transit. Last restocked: June 24, 2023. Total lifetime: 2430.</p>
                        <label class="form-label">Add to Stock</label>
                        <div class="row">
                          <div class="col-md-4">
                            <input type="number" class="form-control" placeholder="Quantity">
                          </div>
                          <div class="col-md-8">
                            <button class="btn btn-success px-3">Confirm</button>
                          </div>
                        </div>
                      </div>
                      <!-- Shipping Tab -->
                      <div class="tab-pane fade p-3" id="shipping" role="tabpanel">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="fulfillment" id="seller" checked>
                          <label class="form-check-label" for="seller">Fulfilled by Seller</label>
                          <small class="text-danger d-block">Warning: You may incur damage fees.</small>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="fulfillment" id="company">
                          <label class="form-check-label" for="company">Fulfilled by Company (Recommended)</label>
                          <small class="text-muted d-block">Handles delivery for a fee. <a class="text-success" href="#">Terms</a></small>
                        </div>
                      </div>
                      <!-- Global Delivery Tab -->
                      <div class="tab-pane fade p-3" id="global" role="tabpanel">
                        <select class="form-select">
                          <option>Worldwide (via company fulfillment)</option>
                          <option>Selected Countries</option>
                          <option>Local (based on your profile address)</option>
                        </select>
                      </div>
                      <!-- Attributes Tab -->
                      <div class="tab-pane fade p-3" id="attributes" role="tabpanel">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="fragile">
                          <label class="form-check-label" for="fragile">Fragile Product</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="biodegradable">
                          <label class="form-check-label" for="biodegradable">Biodegradable</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="frozen">
                          <label class="form-check-label" for="frozen">Frozen Product</label>
                        </div>
                        <div class="row mt-3">
                          <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control">
                          </div>
                        </div>
                      </div>
                      <!-- Advanced Tab -->
                      <div class="tab-pane fade p-3" id="advanced" role="tabpanel">
                        <div class="row">
                          <div class="col-md-6">
                            <label class="form-label">Product ID Type</label>
                            <select class="form-select">
                              <option>ISBN</option>
                              <option>UPC</option>
                              <option>EAN</option>
                              <option>JAN</option>
                            </select>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Product ID</label>
                            <input type="text" class="form-control" placeholder="Enter ID">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>

            <!-- Pricing and Organize -->
            <div class="col-lg-4">
              <!-- Pricing -->
              <div class="card mb-4 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title mb-3">Pricing</h5>

                  <div class="mb-3">
                    <label class="form-label">Base Price</label>
                    <input type="number" class="form-control" placeholder="Price">
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Discounted Price</label>
                    <input type="number" class="form-control" placeholder="Discounted Price">
                  </div>

                  <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Charge tax on this product</label>
                  </div>

                  <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">In stock</label>
                  </div>

                  <button class="btn btn-success w-100">Buy Now</button>
                </div>
              </div>

              <!-- Organize -->
              <div class="card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title mb-3">Organize</h5>

                  <div class="mb-3">
                    <label class="form-label">Vendor</label>
                    <select class="form-select">
                      <option>Select Vendor</option>
                      <option>Vendor 1</option>
                      <option>Vendor 2</option>
                    </select>
                  </div>

                  <div class="mb-3 d-flex align-items-end">
                    <div class="flex-grow-1">
                      <label class="form-label">Category</label>
                      <select class="form-select">
                        <option>Select Category</option>
                        <option>Clothing</option>
                        <option>Electronics</option>
                        <option>Accessories</option>
                      </select>
                    </div>
                    <button class="btn tp_btn ms-2">+</button>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Collection</label>
                    <select class="form-select">
                      <option>Collection</option>
                      <option>Summer</option>
                      <option>Winter</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                      <option>Published</option>
                      <option>Draft</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <input type="text" class="form-control" placeholder="Add tags">
                    <div class="mt-2">
                      <span class="badge bg-light text-dark me-1">Normal ×</span>
                      <span class="badge bg-light text-dark me-1">Standard ×</span>
                      <span class="badge bg-light text-dark me-1">Premium ×</span>
                    </div>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </div>

      </main>

      <footer class="footer">
        <?php include 'includes/footer.php'; ?>
      </footer>
    </div>

    <?php include 'includes/foot-links.php'; ?>
  </body>
</html>
