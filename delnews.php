<?php
// Database connection
include 'conn.php';
// Get the news ID from the query parameter
$id = $_GET['id'];

$delete = "DELETE FROM `news` WHERE id = $id";
mysqli_query($conn,$delete);
header('location:managenews.php');
?>