<?php
$conn = new mysqli("localhost", "root", "", "Farm2kitchen");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
