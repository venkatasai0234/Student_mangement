<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>All Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="data:,">
</head>
<body>

<?php include 'navbar.php'; ?>  <!-- ✅ Shared navbar -->

<div class="container mt-4">
  <h2>All Students</h2>
  <a href="add_student.php" class="btn btn-primary mb-3">+ Add New Student</a>

  <table class="table table-bordered table-striped table-hover">
    <thead class="table-light text-center">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>DOB</th>
        <th>Major</th><th>GPA</th><th>Status</th><th>Address</th><th>Created</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
      if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['first_name']} {$row['last_name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['phone']}</td>
                      <td>{$row['dob']}</td>
                      <td>{$row['major']}</td>
                      <td>{$row['gpa']}</td>
                      <td>{$row['status']}</td>
                      <td>{$row['address']}</td>
                      <td>{$row['created_at']}</td>
                      <td>
                        <a href='edit_student.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_student.php?id={$row['id']}' class='btn btn-danger btn-sm'
                           onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='11' class='text-center text-muted'>No students found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?> <!-- ✅ Shared footer -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
