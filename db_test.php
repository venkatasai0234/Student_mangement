<?php
$host = "sql100.infinityfree.com";   // from your panel
$user = "if0_40026079";              // your MySQL username
$pass = "lO2m5codJrIdUL";        // use the password you set
$db   = "if0_40026079_testdb";       // your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected successfully to MySQL!";
?>
