<?php
$current = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#0055A2;">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">Student Management</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= ($current=='index.php')?'active':'' ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current=='students.php')?'active':'' ?>" href="students.php">View Students</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current=='add_student.php')?'active':'' ?>" href="add_student.php">Add Student</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current=='about.php')?'active':'' ?>" href="about.php">About</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
