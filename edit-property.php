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


if(isset($_POST['update_property'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);

    $property_type = mysqli_real_escape_string($conn, $_POST['property_type']);

    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $bedrooms = mysqli_real_escape_string($conn, $_POST['bedrooms']);

    $bathrooms = mysqli_real_escape_string($conn, $_POST['bathrooms']);

    $description = mysqli_real_escape_string($conn, $_POST['description']);



    // IMAGE UPDATE
    if($_FILES['image']['name'] != ""){

        $image = $_FILES['image']['name'];

        $temp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file($temp_name, "uploads/$image");

    }
    else{

        $image = $row['image'];

    }



    $update = "UPDATE properties SET

    title='$title',
    property_type='$property_type',
    location='$location',
    price='$price',
    bedrooms='$bedrooms',
    bathrooms='$bathrooms',
    image='$image',
    description='$description'

    WHERE id='$id'";


    mysqli_query($conn, $update);

    header("Location: manage-listings.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Property</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-5">

        <h2 class="mb-4">
            Edit Property
        </h2>

<form method="POST" enctype="multipart/form-data">

<div class="row g-4">

<div class="col-md-6">

<label>Property Title</label>

<input type="text"
       name="title"
       class="form-control"
       value="<?php echo $row['title']; ?>">

</div>



<div class="col-md-6">

<label>Property Type</label>

<input type="text"
       name="property_type"
       class="form-control"
       value="<?php echo $row['property_type']; ?>">

</div>



<div class="col-md-6">

<label>Location</label>

<input type="text"
       name="location"
       class="form-control"
       value="<?php echo $row['location']; ?>">

</div>



<div class="col-md-6">

<label>Price</label>

<input type="text"
       name="price"
       class="form-control"
       value="<?php echo $row['price']; ?>">

</div>



<div class="col-md-6">

<label>Bedrooms</label>

<input type="number"
       name="bedrooms"
       class="form-control"
       value="<?php echo $row['bedrooms']; ?>">

</div>



<div class="col-md-6">

<label>Bathrooms</label>

<input type="number"
       name="bathrooms"
       class="form-control"
       value="<?php echo $row['bathrooms']; ?>">

</div>



<div class="col-12">

<label>Current Image</label><br><br>

<img src="uploads/<?php echo $row['image']; ?>"
     width="250">

</div>



<div class="col-12">

<label>Change Image</label>

<input type="file"
       name="image"
       class="form-control">

</div>



<div class="col-12">

<label>Description</label>

<textarea name="description"
          class="form-control"
          rows="5"><?php echo $row['description']; ?></textarea>

</div>



<div class="col-12">

<button type="submit"
        name="update_property"
        class="btn btn-warning">

    Update Property

</button>

</div>

</div>

</form>

</div>

</div>

</body>
</html>