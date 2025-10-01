<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // ensure it's an integer

    // Use prepared statement for safety
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirect back to students.php
header("Location: students.php?msg=deleted");
exit;
?>
