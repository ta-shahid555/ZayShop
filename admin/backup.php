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

      <!-- Page Content -->
      <main class="p-4">
        <div class="container-fluid">
          <h2 class="fw-bold mb-2">Backup Management</h2>
          <p class="text-muted mb-4">
            Manage your database backups safely. You can create new backups, download files, restore old versions, or delete unwanted ones.
          </p>

          <!-- Action Buttons -->
          <div class="d-flex flex-wrap gap-2 mb-4">
            <button class="btn btn-success" id="createBackupBtn">
              <i class="bi bi-plus-circle me-2"></i> Create New Backup
            </button>
            <button class="btn btn-outline-secondary" id="autoBackupBtn">
              <i class="bi bi-arrow-repeat me-2"></i> Auto Backup Settings
            </button>
          </div>

          <!-- Backup Table -->
          <div class="card shadow-sm">
            <div class="card-header bg-transparent fw-bold">Existing Backups</div>
            <div class="card-body table-responsive">
              <table class="table align-middle">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>File Name</th>
                    <th>Date Created</th>
                    <th>Size</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="backupTable">
                  <tr>
                    <td>1</td>
                    <td>backup_2025_10_11.sql</td>
                    <td>Oct 11, 2025 - 02:15 PM</td>
                    <td>45 MB</td>
                    <td><span class="badge bg-success">Verified</span></td>
                    <td>
                      <button class="btn btn-sm btn-success"><i class="bi bi-download"></i></button>
                      <button class="btn btn-sm tp_btn"><i class="bi bi-arrow-counterclockwise"></i></button>
                      <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-trash"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>backup_2025_09_30.sql</td>
                    <td>Sep 30, 2025 - 04:45 PM</td>
                    <td>43 MB</td>
                    <td><span class="badge bg-secondary">Archived</span></td>
                    <td>
                      <button class="btn btn-sm btn-success"><i class="bi bi-download"></i></button>
                      <button class="btn btn-sm tp_btn"><i class="bi bi-arrow-counterclockwise"></i></button>
                      <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-trash"></i></button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Restore Confirmation Modal -->
          <div class="modal fade" id="restoreModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Confirm Restore</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  Are you sure you want to restore this backup? Current data will be replaced.
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-success" id="confirmRestoreBtn">Yes, Restore</button>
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
    <script src="assets/js/backup.js"></script>
  </body>
</html>
