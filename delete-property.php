<?php

session_start();

include "config.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

$id = $_GET['id'];

$query = "SELECT * FROM properties WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

$image = $row['image'];

unlink("uploads/" . $image);

$delete = "DELETE FROM properties WHERE id='$id'";

mysqli_query($conn, $delete);

header("Location: manage-listings.php");

?>