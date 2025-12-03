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

      <main>
        <div class="container my-4">
          <div class="page-container">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
              <h2 class="text-success fw-bold">Settings</h2>
              <button class="btn btn-success btn-sm"><i class='bx bx-save me-1'></i>Save Changes</button>
            </div>

            <div class="row g-4">
              <!-- Sidebar Tabs -->
              <div class="col-lg-3">
                <div class="nav flex-column nav-pills settings-tabs" id="settingsTabs" role="tablist">
                  <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#account" type="button" role="tab">
                    <i class='bx bx-user-circle me-2'></i>Account
                  </button>
                  <button class="nav-link" data-bs-toggle="pill" data-bs-target="#security" type="button" role="tab">
                    <i class='bx bx-lock-alt me-2'></i>Security
                  </button>
                  <button class="nav-link" data-bs-toggle="pill" data-bs-target="#notifications" type="button" role="tab">
                    <i class='bx bx-bell me-2'></i>Notifications
                  </button>
                  <button class="nav-link" data-bs-toggle="pill" data-bs-target="#preferences" type="button" role="tab">
                    <i class='bx bx-cog me-2'></i>Preferences
                  </button>
                </div>
              </div>

              <!-- Content -->
              <div class="col-lg-9">
                <div class="tab-content">

                  <!-- Account -->
                  <div class="tab-pane fade show active" id="account" role="tabpanel">
                    <div class="card custom mb-3">
                      <div class="card-header"><h6 class="mb-0">Profile Information</h6></div>
                      <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                          <img src="https://picsum.photos/100" class="profile-pic" id="profilePreview" alt="Profile">
                          <div>
                            <label class="btn btn-outline-secondary btn-sm mb-1">
                              <input type="file" id="profileUpload" hidden>
                              <i class='bx bx-upload me-1'></i>Upload
                            </label>
                            <div class="text-muted small">Allowed: JPG, PNG. Max size 2MB.</div>
                          </div>
                        </div>
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" placeholder="Enter your name">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="you@example.com">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" placeholder="+92 333 0000000">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" placeholder="Enter address">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Security -->
                  <div class="tab-pane fade" id="security" role="tabpanel">
                    <div class="card custom mb-3">
                      <div class="card-header"><h6 class="mb-0">Change Password</h6></div>
                      <div class="card-body">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPass">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                              <input type="password" class="form-control" id="newPass">
                              <button class="btn btn-outline-secondary" type="button" id="togglePass">
                                <i class='bx bx-show'></i>
                              </button>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPass">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Notifications -->
                  <div class="tab-pane fade" id="notifications" role="tabpanel">
                    <div class="card custom mb-3">
                      <div class="card-header"><h6 class="mb-0">Notifications</h6></div>
                      <div class="card-body">
                        <div class="form-check form-switch mb-2">
                          <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                          <label class="form-check-label" for="emailNotif">Email notifications</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                          <input class="form-check-input" type="checkbox" id="smsNotif">
                          <label class="form-check-label" for="smsNotif">SMS notifications</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                          <input class="form-check-input" type="checkbox" id="pushNotif" checked>
                          <label class="form-check-label" for="pushNotif">Push notifications</label>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Preferences -->
                  <div class="tab-pane fade" id="preferences" role="tabpanel">
                    <div class="card custom mb-3">
                      <div class="card-header"><h6 class="mb-0">Preferences</h6></div>
                      <div class="card-body">
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="radio" name="theme" id="lightTheme" checked>
                          <label class="form-check-label" for="lightTheme">Light Mode</label>
                        </div>
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="radio" name="theme" id="darkTheme">
                          <label class="form-check-label" for="darkTheme">Dark Mode</label>
                        </div>
                        <hr>
                        <label class="form-label">Language</label>
                        <select class="form-select" style="max-width: 300px;">
                          <option>English</option>
                          <option>Urdu</option>
                          <option>Spanish</option>
                          <option>Arabic</option>
                        </select>
                      </div>
                    </div>
                  </div>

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
