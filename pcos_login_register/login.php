<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'pcos_db');

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if ($result->num_rows > 0) {
  $_SESSION['email'] = $email;
  echo "Login successful!";
  // header("Location: dashboard.php");
} else {
  echo "Invalid email or password.";
}
?>