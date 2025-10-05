<?php
include 'conn.php';

// Get the user ID from the query parameter
$deleteId = $_GET['id'];

$delete = "DELETE FROM users WHERE id = $deleteId";
mysqli_query($conn, $delete);

header('location:userlist.php');
?>