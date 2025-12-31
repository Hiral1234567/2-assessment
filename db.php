<?php
$conn = mysqli_connect("localhost", "root", "", "oop_php");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
