<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include 'includes/head-links.php'; ?>
    <title>Backup Management - Admin Dashboard</title>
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
          <h2 class="fw-bold mb-4">Backup Management</h2>
          
          <!-- Alert for Success/Error (Optional) -->
          <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-<?php echo $_GET['type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
              <?php echo htmlspecialchars($_GET['msg']); ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <!-- Backup Actions Card -->
          <div class="row g-4 mb-4">
            <div class="col-md-6">
              <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">
                  Create New Backup
                </div>
                <div class="card-body text-center">
                  <p class="mb-3">Generate a full database backup (SQL file).</p>
                  <form method="POST" action="">
                    <button type="submit" name="create_backup" class="btn btn-primary btn-lg">
                      <i class="bi bi-download me-2"></i>Create Backup
                    </button>
                  </form>
                  <?php
                  // PHP Logic for Creating Backup
                  if (isset($_POST['create_backup'])) {
                    // Database connection (replace with your DB details)
                    $host = 'localhost';
                    $user = 'your_db_user';
                    $pass = 'your_db_pass';
                    $db_name = 'your_database_name';
                    
                    $backup_dir = 'backups/'; // Create this folder with write permissions (chmod 755)
                    if (!is_dir($backup_dir)) mkdir($backup_dir, 0755, true);
                    
                    $filename = $backup_dir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
                    $conn = new mysqli($host, $user, $pass, $db_name);
                    
                    if ($conn->connect_error) {
                      die('Connection failed: ' . $conn->connect_error);
                    }
                    
                    $sql = '';
                    $tables = [];
                    
                    // Get all tables
                    $result = $conn->query('SHOW TABLES');
                    while ($row = $result->fetch_row()) {
                      $tables[] = $row[0];
                    }
                    
                    // Generate SQL dump
                    foreach ($tables as $table) {
                      $result = $conn->query('SELECT * FROM ' . $table);
                      $num_fields = $result->field_count;
                      
                      $sql .= 'DROP TABLE IF EXISTS ' . $table . ';';
                      $row2 = $conn->query('SHOW CREATE TABLE ' . $table);
                      $row2 = $row2->fetch_row();
                      $sql .= "\n\n" . $row2[1] . ";\n\n";
                      
                      for ($i = 0; $i < $num_fields; $i++) {
                        while ($row = $result->fetch_row()) {
                          $sql .= 'INSERT INTO ' . $table . ' VALUES(';
                          for ($j = 0; $j < $num_fields; $j++) {
                            $row[$j] = addslashes($row[$j]);
                            $row[$j] = str_replace("\n", "\\n", $row[$j]);
                            if (isset($row[$j])) {
                              $sql .= '"' . $row[$j] . '"';
                            } else {
                              $sql .= '""';
                            }
                            if ($j < ($num_fields - 1)) $sql .= ',';
                          }
                          $sql .= ");\n";
                        }
                      }
                      $sql .= "\n\n\n";
                    }
                    
                    // Write to file
                    $handle = fopen($filename, 'w+');
                    fwrite($handle, $sql);
                    fclose($handle);
                    
                    $conn->close();
                    
                    // Redirect with success message
                    header('Location: backup.php?msg=Backup created successfully!&type=success');
                    exit;
                  }
                  ?>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card shadow-sm">
                <div class="card-header bg-info text-white fw-bold">
                  Backup Stats
                </div>
                <div class="card-body">
                  <p><strong>Total Backups:</strong> <?php echo count(glob('backups/*.sql')); ?></p>
                  <p><strong>Latest Backup:</strong> <?php 
                    $files = glob('backups/*.sql');
                    if (!empty($files)) {
                      $latest = basename(max($files));
                      echo htmlspecialchars($latest);
                    } else {
                      echo 'None';
                    }
                  ?></p>
                </div>
              </div>
            </div>
          </div>

          <!-- Backups List Table -->
          <div class="card shadow-sm">
            <div class="card-header bg-transparent fw-bold">Existing Backups</div>
            <div class="card-body table-responsive">
              <table class="table align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Filename</th>
                    <th>Date Created</th>
                    <th>Size</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $backup_files = glob('backups/*.sql');
                  if (empty($backup_files)) {
                    echo '<tr><td colspan="4" class="text-center text-muted">No backups found. Create one above!</td></tr>';
                  } else {
                    foreach ($backup_files as $file) {
                      $filename = basename($file);
                      $size = filesize($file);
                      $date = date('Y-m-d H:i:s', filemtime($file));
                      echo "
                      <tr>
                        <td>" . htmlspecialchars($filename) . "</td>
                        <td>" . $date . "</td>
                        <td>" . number_format($size / 1024) . " KB</td>
                        <td>
                          <a href='$file' class='btn btn-sm btn-success' download>Download</a>
                          <a href='?delete=" . urlencode($filename) . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
                    }
                  }
                  
                  // Handle Delete
                  if (isset($_GET['delete'])) {
                    $delete_file = 'backups/' . basename($_GET['delete']);
                    if (file_exists($delete_file) && unlink($delete_file)) {
                      header('Location: backup.php?msg=Backup deleted!&type=warning');
                    } else {
                      header('Location: backup.php?msg=Failed to delete!&type=danger');
                    }
                    exit;
                  }
                  ?>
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