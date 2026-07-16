<?php
$conn = new mysqli("localhost", "root", "", "cybersecurity");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>