<?php
include 'conn.php';
$id =$_GET['id'];

$sql = "DELETE FROM `blogs` WHERE id = $id";
mysqli_query($conn,$sql);
header("Location: manageblog.php");
?>