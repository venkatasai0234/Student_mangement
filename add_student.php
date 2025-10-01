<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="data:,">
</head>
<body>

<?php include 'navbar.php'; ?> <!-- ✅ use shared navbar -->

<div class="container mt-4">
  <h2>Add Student</h2>
  <a href="students.php" class="btn btn-secondary mb-3">← Back</a>

  <form method="POST">
    <div class="row">
      <div class="col-md-6">
        <input class="form-control mb-2" type="text" name="first_name" placeholder="First Name" required>
      </div>
      <div class="col-md-6">
        <input class="form-control mb-2" type="text" name="last_name" placeholder="Last Name" required>
      </div>
    </div>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="text" name="phone" placeholder="Phone">
    <input class="form-control mb-2" type="date" name="dob">
    <input class="form-control mb-2" type="text" name="major" placeholder="Major">
    <input class="form-control mb-2" type="number" step="0.01" name="gpa" placeholder="GPA">
    <select class="form-control mb-2" name="status">
      <option value="Active">Active</option>
      <option value="Inactive">Inactive</option>
    </select>
    <textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>
    <button class="btn btn-success" type="submit">Add Student</button>
  </form>

  <?php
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

      $sql = "INSERT INTO students 
              (first_name, last_name, email, phone, dob, major, gpa, status, address) 
              VALUES 
              ('$first_name', '$last_name', '$email', '$phone', '$dob', '$major', '$gpa', '$status', '$address')";

      if ($conn->query($sql)) {
          echo "<div class='alert alert-success mt-3'> Student added successfully!</div>";
      } else {
          echo "<div class='alert alert-danger mt-3'> Error: " . $conn->error . "</div>";
      }
  }
  ?>
</div>

<?php include 'footer.php'; ?> <!-- ✅ add footer here -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
