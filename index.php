<?php 
include 'db.php';

// Fetch statistics
$total_students = 0;
$active_students = 0;
$average_gpa = 0.00;

// Total students
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
if ($row = $result->fetch_assoc()) {
    $total_students = $row['total'];
}

// Active students
$result = $conn->query("SELECT COUNT(*) AS active FROM students WHERE status='Active'");
if ($row = $result->fetch_assoc()) {
    $active_students = $row['active'];
}

// Average GPA
$result = $conn->query("SELECT AVG(gpa) AS avg_gpa FROM students");
if ($row = $result->fetch_assoc()) {
    $average_gpa = number_format((float)$row['avg_gpa'], 2);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="data:,">
  <style>
    /* Hover effect for stat/feature cards */
    .card-popup {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-popup:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    /* Theme color */
    .btn-primary, .bg-primary {
      background-color: #0055A2 !important;
      border-color: #0055A2 !important;
    }
    .btn-primary:hover {
      background-color: #003d73 !important;
      border-color: #003d73 !important;
    }
  </style>
</head>
<body>

  <?php include 'navbar.php'; ?>  

  <!-- Main Content -->
  <div class="container mt-5 text-center">
    <h1 class="fw-bold">Welcome to Student Management System</h1>
    <p class="lead">A PHP & MySQL based web application to manage student records</p>

    <div class="alert alert-success w-50 mx-auto mt-3">
      Database Connection Status: Connected Successfully
    </div>

    <!-- Stats Section -->
    <div class="row mt-5">
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h3><?= $total_students ?></h3>
          <p class="text-muted">Total Students</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h3><?= $active_students ?></h3>
          <p class="text-muted">Active Students</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h3><?= $average_gpa ?></h3>
          <p class="text-muted">Average GPA</p>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="row mt-5">
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h4>👥 View Students</h4>
          <p>Browse and manage all registered students.</p>
          <a href="students.php" class="btn btn-primary">Go →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h4>➕ Add Students</h4>
          <p>Register new students with their details.</p>
          <a href="add_student.php" class="btn btn-success">Go →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center card-popup">
          <h4>About</h4>
          <p>Learn more about the developer and this project.</p>
          <a href="about.php" class="btn btn-secondary">Go →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>  

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
