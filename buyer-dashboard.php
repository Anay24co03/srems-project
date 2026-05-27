<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buyer Dashboard - SREMS</title>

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
<aside class="sidebar" id="sidebar">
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
                    <a href="properties.php">
                        <i class="fa-solid fa-house"></i>
                        Properties
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa-solid fa-heart"></i>
                        Saved
                    </a>
                </li>

                <li>
                    <a href="compare.html">
                        <i class="fa-solid fa-code-compare"></i>
                        Compare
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



    <!-- Main Content -->
    <main class="dashboard-main">

        <!-- Topbar -->
        <!-- Topbar -->
<div class="dashboard-topbar">

    <div class="d-flex align-items-center gap-3">

        <!-- Mobile Menu Button -->
        <button class="menu-toggle-btn d-lg-none"
                onclick="toggleSidebar()">

            <i class="fa-solid fa-bars"></i>

        </button>

        <h2 class="fw-bold mb-0">
            Buyer Dashboard
        </h2>

    </div>

    <div class="user-profile">

        <img src="https://i.pravatar.cc/100"
             alt="User">

    </div>

</div>



        <!-- Stats Cards -->
        <div class="row g-4 mt-2">

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            25
                        </h3>

                        <p class="text-secondary mb-0">
                            Saved Properties
                        </p>

                    </div>

                    <i class="fa-solid fa-heart dashboard-icon"></i>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            12
                        </h3>

                        <p class="text-secondary mb-0">
                            Compared Properties
                        </p>

                    </div>

                    <i class="fa-solid fa-code-compare dashboard-icon"></i>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            40
                        </h3>

                        <p class="text-secondary mb-0">
                            Viewed Listings
                        </p>

                    </div>

                    <i class="fa-solid fa-eye dashboard-icon"></i>

                </div>

            </div>

        </div>



        <!-- Recent Properties -->
        <section class="mt-5">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3 class="fw-bold">
                    Recent Properties
                </h3>

                <a href="properties.php"
                   class="btn btn-custom">

                    View All

                </a>

            </div>


            <div class="row g-4">

                <!-- Property -->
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



                <!-- Property -->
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



                <!-- Property -->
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
<script>

function toggleSidebar(){

    document.getElementById("sidebar")
    .classList.toggle("show-sidebar");

}

</script>
<script src="js/main.js"></script>
</body>
</html>