<?php
include 'db.php';


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $student = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name  = $conn->real_escape_string($_POST['last_name']);
    $email      = $conn->real_escape_string($_POST['email']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $dob        = $conn->real_escape_string($_POST['dob']);
    $major      = $conn->real_escape_string($_POST['major']);
    $gpa        = $conn->real_escape_string($_POST['gpa']);
    $status     = $conn->real_escape_string($_POST['status']);
    $address    = $conn->real_escape_string($_POST['address']);

    $sql = "UPDATE students SET 
              first_name='$first_name',
              last_name='$last_name',
              email='$email',
              phone='$phone',
              dob='$dob',
              major='$major',
              gpa='$gpa',
              status='$status',
              address='$address'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: students.php?msg=updated");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Student Management</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="students.php">View Students</a></li>
        <li class="nav-item"><a class="nav-link" href="add_student.php">Add Student</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
<h2>Edit Student</h2>
<a href="students.php" class="btn btn-secondary mb-3">← Back</a>

<form method="POST">
  <div class="row">
    <div class="col-md-6">
      <input class="form-control mb-2" type="text" name="first_name" value="<?= $student['first_name'] ?>" required>
    </div>
    <div class="col-md-6">
      <input class="form-control mb-2" type="text" name="last_name" value="<?= $student['last_name'] ?>" required>
    </div>
  </div>
  <input class="form-control mb-2" type="email" name="email" value="<?= $student['email'] ?>" required>
  <input class="form-control mb-2" type="text" name="phone" value="<?= $student['phone'] ?>">
  <input class="form-control mb-2" type="date" name="dob" value="<?= $student['dob'] ?>">
  <input class="form-control mb-2" type="text" name="major" value="<?= $student['major'] ?>">
  <input class="form-control mb-2" type="number" step="0.01" name="gpa" value="<?= $student['gpa'] ?>">
  <select class="form-control mb-2" name="status">
    <option value="Active" <?= $student['status']=='Active'?'selected':'' ?>>Active</option>
    <option value="Inactive" <?= $student['status']=='Inactive'?'selected':'' ?>>Inactive</option>
  </select>
  <textarea class="form-control mb-2" name="address"><?= $student['address'] ?></textarea>
  <button class="btn btn-warning" type="submit">Update Student</button>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
