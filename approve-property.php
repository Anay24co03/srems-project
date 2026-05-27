<?php

include "config.php";

$id = $_GET['id'];

$query = "UPDATE properties
SET status='Approved'
WHERE id='$id'";

mysqli_query($conn, $query);

header("Location: admin-dashboard.php");

?>