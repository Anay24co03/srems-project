<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

if($_SESSION['user_role'] != "seller"){

    header("Location: login.php");

    exit();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seller Dashboard - SREMS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <!-- CSS -->
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

</head>
<body>


<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div>

            <h2 class="logo">
                SREMS
            </h2>

            <ul class="sidebar-menu">

                <li>
                    <a href="#" class="active">
                        <i class="fa-solid fa-chart-line"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="add-property.php">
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
    <a href="seller-enquiries.php">
        <i class="fa-solid fa-envelope"></i>
        Enquiries
    </a>
</li>

                <li>
                    <a href="#">
                        <i class="fa-solid fa-message"></i>
                        Messages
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



    <!-- Main -->
    <main class="dashboard-main">

        <!-- Topbar -->
        <div class="dashboard-topbar">

            <h2 class="fw-bold">
                Seller Dashboard
            </h2>

            <div class="user-profile">

                <img src="https://i.pravatar.cc/100"
                     alt="User">

            </div>

        </div>



        <!-- Stats -->
        <div class="row g-4 mt-2">

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            18
                        </h3>

                        <p class="text-secondary mb-0">
                            Total Listings
                        </p>

                    </div>

                    <i class="fa-solid fa-building dashboard-icon"></i>

                </div>

            </div>



            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            12
                        </h3>

                        <p class="text-secondary mb-0">
                            Active Listings
                        </p>

                    </div>

                    <i class="fa-solid fa-house dashboard-icon"></i>

                </div>

            </div>



            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            240
                        </h3>

                        <p class="text-secondary mb-0">
                            Total Views
                        </p>

                    </div>

                    <i class="fa-solid fa-eye dashboard-icon"></i>

                </div>

            </div>

        </div>



        <!-- Recent Listings -->
        <section class="mt-5">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3 class="fw-bold">
                    Recent Listings
                </h3>

                <a href="add-property.php"
                   class="btn btn-custom">

                    Add Property

                </a>

            </div>



            <div class="row g-4">

                <!-- Card -->
                <div class="col-lg-4 col-md-6">

                    <div class="card-custom">

                        <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?q=80&w=1200&auto=format&fit=crop"
                             alt="Property">

                        <div class="p-4">

                            <h5 class="fw-bold">
                                Luxury Villa
                            </h5>

                            <p class="text-secondary">
                                Goa, India
                            </p>

                            <h4 class="text-warning fw-bold">
                                ₹1.2 Cr
                            </h4>

                        </div>

                    </div>

                </div>



                <!-- Card -->
                <div class="col-lg-4 col-md-6">

                    <div class="card-custom">

                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1200&auto=format&fit=crop"
                             alt="Property">

                        <div class="p-4">

                            <h5 class="fw-bold">
                                Modern Apartment
                            </h5>

                            <p class="text-secondary">
                                Mumbai, India
                            </p>

                            <h4 class="text-warning fw-bold">
                                ₹85 Lakh
                            </h4>

                        </div>

                    </div>

                </div>



                <!-- Card -->
                <div class="col-lg-4 col-md-6">

                    <div class="card-custom">

                        <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?q=80&w=1200&auto=format&fit=crop"
                             alt="Property">

                        <div class="p-4">

                            <h5 class="fw-bold">
                                Premium House
                            </h5>

                            <p class="text-secondary">
                                Pune, India
                            </p>

                            <h4 class="text-warning fw-bold">
                                ₹95 Lakh
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>
<script src="js/main.js"></script>
</body>
</html>