<!DOCTYPE html>
<html>
<head>
  <title>About Me - Student Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" href="data:,">
  <style>
    .navbar-custom {
      background-color: #0055A2 !important;
    }
    .profile-pic {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #0055A2;
      margin-bottom: 20px;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    }
    .social-icons a {
      margin: 0 10px;
      font-size: 1.5rem;
      text-decoration: none;
    }
    .btn-github {
      background-color: #24292f;
      color: #fff;
    }
    .btn-github:hover { background-color: #000; color:#fff; }
    .btn-linkedin {
      background-color: #0a66c2;
      color: #fff;
    }
    .btn-linkedin:hover { background-color: #004182; color:#fff; }
    .btn-email {
      background-color: #25D366;
      color: #fff;
    }
    .btn-email:hover { background-color: #128C7E; color:#fff; }

    .tech-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .tech-card:hover {
      transform: scale(1.05);
      box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
    }
    /* Sticky footer fix */
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }
    .container {
      flex: 1;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?> <!-- Shared navbar -->

<div class="container mt-4">
  <h2 class="text-center mb-4 fw-bold">About Me</h2>

  <div class="card p-4 shadow-sm text-center mb-4">
    <!-- Profile Picture -->
    <img src="venkata.JPG" alt="Venkata Siva Sai Krishna Prasad Yedupati" class="profile-pic mx-auto">

    <!-- Name -->
    <h3 class="fw-bold mt-2">Venkata Siva Sai Krishna Prasad Yedupati</h3>
    <p class="text-muted">Master’s Student in Software Engineering<br>San José State University (SJSU)</p>

    <!-- Bio -->
    <p class="mt-3">
  My <b>Student Management System</b> started as a class assignment, but I wanted it to feel like a 
  real-world project. It’s a complete web application where students can be added, updated, listed, 
  or removed — the full set of <b>CRUD operations</b>.  
  I built it using <b>PHP</b> and <b>MySQL</b> for the backend, gave it a modern, responsive design with <b>Bootstrap</b>, 
  and deployed it on <b>InfinityFree</b> hosting.  
  This project not only sharpened my coding skills but also taught me how to handle deployment and 
  make an app available online for anyone to use.
</p>

  </div>

  <!-- Technology Stack -->
  <h4 class="fw-bold text-center mb-3"> Technology Stack</h4>
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <div class="card p-3 tech-card">
        <i class="bi bi-server fs-1 text-primary"></i>
        <h5 class="mt-2">Backend</h5>
        <p>PHP 8.x</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card p-3 tech-card">
        <i class="bi bi-database fs-1 text-success"></i>
        <h5 class="mt-2">Database</h5>
        <p>MySQL + phpMyAdmin</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card p-3 tech-card">
        <i class="bi bi-palette fs-1 text-warning"></i>
        <h5 class="mt-2">Frontend</h5>
        <p>HTML5, CSS3, Bootstrap 5, JavaScript</p>
      </div>
    </div>
    <div class="col-md-6 mb-3">
      <div class="card p-3 tech-card">
        <i class="bi bi-cloud-upload fs-1 text-info"></i>
        <h5 class="mt-2">Hosting</h5>
        <p>InfinityFree (Free Web Hosting)</p>
      </div>
    </div>
    <div class="col-md-6 mb-3">
      <div class="card p-3 tech-card">
        <i class="bi bi-tools fs-1 text-danger"></i>
        <h5 class="mt-2">Tools</h5>
        <p>phpMyAdmin, GitHub</p>
      </div>
    </div>
  </div>

  <!-- Contact Links -->
  <h4 class="fw-bold text-center mt-4"> Connect with Me</h4>
  <div class="d-flex justify-content-center mt-3">
    <a href="mailto:venkatasai0234@gmail.com" class="btn btn-email me-2"><i class="bi bi-envelope-fill"></i> Email</a>
    <a href="https://github.com/venkatasai0234" target="_blank" class="btn btn-github me-2"><i class="bi bi-github"></i> GitHub</a>
    <a href="https://www.linkedin.com/in/venkata-siva-sai-krishna-prasad-588783214/" target="_blank" class="btn btn-linkedin"><i class="bi bi-linkedin"></i> LinkedIn</a>
  </div>
</div>

<?php include 'footer.php'; ?> <!-- ✅ Shared footer -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
