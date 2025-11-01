<?php
require('db_connect.php');

// Validate input
if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['comment'])) {
  die("All fields are required.");
}

// Sanitize inputs
$name = $conn->real_escape_string(trim($_POST['name']));
$email = $conn->real_escape_string(trim($_POST['email']));
$comment = $conn->real_escape_string(trim($_POST['comment']));
$datetime = date('Y-m-d H:i:s');

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  die("Invalid email format.");
}

$sql = "INSERT INTO $tbl_name (name, email, comment, datetime) 
        VALUES ('$name', '$email', '$comment', '$datetime')";

if ($conn->query($sql) === TRUE) {
  header("Location: /?success=1");
  exit();
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>