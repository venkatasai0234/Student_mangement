<?php
$host = "127.0.0.1";     // force local connection
$user = "root";          // default MySQL user
$pass = "";              // leave blank if no password
$db   = "student_db";    // your local DB

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Debugging: confirm database + table columns
$result = $conn->query("SELECT DATABASE() AS db");
$row = $result->fetch_assoc();
echo "Connected to DB: " . $row['db'] . "<br>";

$res = $conn->query("SHOW COLUMNS FROM students");
while ($col = $res->fetch_assoc()) {
    echo $col['Field'] . " | ";
}
?>
