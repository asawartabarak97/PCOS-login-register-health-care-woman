<?php
$conn = new mysqli('localhost', 'root', '', 'pcos_db');

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
echo "Registered successfully! <a href='login.html'>Login here</a>";
?>