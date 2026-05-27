<?php

session_start();

include "config.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

if($_SESSION['user_role'] != "seller"){

    header("Location: login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add_property'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);

    $property_type = mysqli_real_escape_string($conn, $_POST['property_type']);

    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $bedrooms = mysqli_real_escape_string($conn, $_POST['bedrooms']);

    $bathrooms = mysqli_real_escape_string($conn, $_POST['bathrooms']);

    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $_FILES['image']['name'];

    $tmp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name, "uploads/" . $image);

    $query = "INSERT INTO properties(

    user_id,
    title,
    property_type,
    location,
    price,
    bedrooms,
    bathrooms,
    image,
    description,
    status

    )

    VALUES(

    '$user_id',
    '$title',
    '$property_type',
    '$location',
    '$price',
    '$bedrooms',
    '$bathrooms',
    '$image',
    '$description',
    'Pending'

    )";

    if(mysqli_query($conn, $query)){

        echo "<script>
                alert('Property Added Successfully');
              </script>";

    }
    else{

        echo "<script>
                alert('Failed To Add Property');
              </script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Add Property - SREMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="css/responsive.css">

</head>

<body>

<div class="dashboard-wrapper">

    <aside class="sidebar">

        <div>

            <h2 class="logo">
                SREMS
            </h2>

            <ul class="sidebar-menu">

                <li>

                    <a href="seller-dashboard.php">

                        <i class="fa-solid fa-chart-line"></i>

                        Dashboard

                    </a>

                </li>

                <li>

                    <a href="#" class="active">

                        <i class="fa-solid fa-plus"></i>

                        Add Property

                    </a>

                </li>

                <li>

                    <a href="manage-listings.php">

                        <i class="fa-solid fa-list"></i>

                        Manage Listings

                    </a>

                </li>

                <li>

                    <a href="logout.php">

                        <i class="fa-solid fa-right-from-bracket"></i>

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </aside>

    <main class="dashboard-main">

        <div class="dashboard-topbar">

            <h2 class="fw-bold">
                Add New Property
            </h2>

        </div>

        <div class="property-form-container mt-4">

            <form method="POST"
                  enctype="multipart/form-data">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Property Title
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control form-control-lg"
                               placeholder="Enter property title"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Property Type
                        </label>

                        <select name="property_type"
                                class="form-select form-select-lg"
                                required>

                            <option value="Villa">Villa</option>
                            <option value="Apartment">Apartment</option>
                            <option value="House">House</option>
                            <option value="Shop">Shop</option>
                            <option value="Land">Land</option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Location
                        </label>

                        <input type="text"
                               name="location"
                               class="form-control form-control-lg"
                               placeholder="Enter location"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Price
                        </label>

                        <input type="text"
                               name="price"
                               class="form-control form-control-lg"
                               placeholder="Enter price"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Bedrooms
                        </label>

                        <input type="number"
                               name="bedrooms"
                               class="form-control form-control-lg"
                               placeholder="No. of bedrooms">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Bathrooms
                        </label>

                        <input type="number"
                               name="bathrooms"
                               class="form-control form-control-lg"
                               placeholder="No. of bathrooms">

                    </div>

                    <div class="col-12">

                        <label class="form-label">
                            Upload Property Image
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control form-control-lg"
                               required>

                    </div>

                    <div class="col-12">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="6"
                                  placeholder="Enter property description"
                                  required></textarea>

                    </div>

                    <div class="col-12">

                        <button type="submit"
                                name="add_property"
                                class="btn btn-custom px-5 py-3">

                            Add Property

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </main>

</div>

<script src="js/main.js"></script>

</body>
</html>