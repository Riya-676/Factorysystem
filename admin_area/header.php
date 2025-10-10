<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Factory Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <!-- Font Awesome CDN -->
  <!-- Latest Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>

<body>
 <nav class="navbar navbar-expand-lg navbar-dark nav-container">
    <div class="container-fluid">
      <a class="navbar-brand">Factory System</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
          <li class="nav-item"><a class="nav-link" href="machines.php">Machines</a></li>
          <li class="nav-item"><a class="nav-link" href="salary.php">Salary</a></li>
          <li class="nav-item"><a class="nav-link" href="production.php">Production</a></li>
          <li class="nav-item"><a class="nav-link" href="rawmaterial.php">Raw-Materials</a></li>
        </ul>

        <!-- Profile Icon (opens modal instead of redirect) -->
        <a class="nav-link me-3 profile-btn" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
          <i class="fas fa-user"></i>
        </a>

        <a href="logout.php" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Profile Modal -->
  <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Admin Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" id="profileContent">
          <!-- Profile info will load here -->
        </div>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Load profile details dynamically when modal opens
    $('#profileModal').on('show.bs.modal', function () {
        $("#profileContent").load("profile_info.php");
    });
  </script>
</body>
</html>