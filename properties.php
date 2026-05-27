<?php
session_start();
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Properties - SREMS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <!-- CSS -->
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

</head>
<body>


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background:#0f172a;">

        <div class="container">

            <a class="navbar-brand fw-bold" href="#">
                SREMS
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="properties.php">
                        
                            Properties
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            Login
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>
    <!-- Navbar End -->



    <!-- Page Header -->
    <section class="property-header py-5 text-white">

        <div class="container text-center">

            <h1 class="fw-bold display-5">
                Explore Properties
            </h1>

            <p>
                Find your perfect dream property
            </p>

        </div>

    </section>



   <!-- Search Filter Section -->
<section class="py-5 bg-white">

    <div class="container">

        <div class="search-box p-4 rounded-4 shadow">

            <form method="GET">

                <div class="row g-3">

                    <!-- Location -->
                    <div class="col-lg-3">

                        <input type="text"
                               name="location"
                               class="form-control form-control-lg"
                               placeholder="Search Goa Area">

                    </div>



                    <!-- Property Type -->
                    <div class="col-lg-3">

                        <select name="type"
                                class="form-select form-select-lg">

                            <option value="">
                                Property Type
                            </option>

                            <option value="Villa">
                                Villa
                            </option>

                            <option value="Apartment">
                                Apartment
                            </option>

                            <option value="House">
                                House
                            </option>

                            <option value="Shop">
                                Shop
                            </option>

                            <option value="Land">
                                Land
                            </option>

                        </select>

                    </div>



                    <!-- Budget -->
                    <div class="col-lg-3">

                        <select name="budget"
                                class="form-select form-select-lg">

                            <option value="">
                                Budget
                            </option>

                            <option value="5000000">
                                Below ₹50 Lakh
                            </option>

                            <option value="10000000">
                                Below ₹1 Crore
                            </option>

                            <option value="20000000">
                                Below ₹2 Crore
                            </option>

                        </select>

                    </div>



                    <!-- Search Button -->
                    <div class="col-lg-3">

                        <button type="submit"
                                class="btn btn-custom w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</section>


    <!-- Property Listing -->
    <section class="py-5">

        <div class="container">

            <div class="row g-4">

           <?php
include "config.php";

$seller_id = $_SESSION['user_id'];

$query = "SELECT * FROM properties
          WHERE seller_id='$seller_id'
          ORDER BY id DESC";


$query = "SELECT * FROM properties WHERE status='Approved'";

if(isset($_GET['location']) && $_GET['location'] != ""){

    $location = mysqli_real_escape_string($conn, $_GET['location']);

    $query .= " AND location LIKE '%$location%'";

}


if(isset($_GET['type']) && $_GET['type'] != ""){

    $type = mysqli_real_escape_string($conn, $_GET['type']);

    $query .= " AND property_type='$type'";

}


if(isset($_GET['budget']) && $_GET['budget'] != ""){

    $budget = mysqli_real_escape_string($conn, $_GET['budget']);

    $query .= " AND price <= '$budget'";

}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-lg-4 col-md-6 property-card"
     data-location="<?php echo strtolower($row['location']); ?>">

    <div class="card-custom">

        <!-- Property Image -->
        <img src="uploads/<?php echo $row['image']; ?>"
             alt="Property"
             style="height:250px;
                    width:100%;
                    object-fit:cover;">

        <!-- Content -->
        <div class="p-4">

            <div class="d-flex justify-content-between mb-2">

                <span class="badge bg-warning text-dark">

                    <?php echo $row['property_type']; ?>

                </span>

                <span class="text-secondary">

                    <?php echo $row['location']; ?>

                </span>

            </div>

            <h4 class="fw-bold">

                <?php echo $row['title']; ?>

            </h4>

            <p class="text-secondary">

                <?php echo substr($row['description'],0,80); ?>...

            </p>

            <div class="d-flex justify-content-between align-items-center">

                <h4 class="text-warning fw-bold">

                    ₹<?php echo $row['price']; ?>

                </h4>

                <a href="property-details.php?id=<?php echo $row['id']; ?>"
   class="btn btn-custom">

    View Details

</a>

            </div>

        </div>

    </div>

</div>

<?php
}
?>

    </div>

</div>

    </section>



    <!-- Footer -->
    <footer class="py-4 text-center text-white"
            style="background:#0f172a;">

        <div class="container">

            <h5 class="fw-bold">
                SREMS
            </h5>

            <p class="mb-0">
                Smart Real Estate Management System
            </p>

        </div>

    </footer>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>

/* ================= SEARCH ================= */

const searchBtn =
document.getElementById("searchBtn");

searchBtn.addEventListener("click", () => {

    const searchValue =
    document.getElementById("locationSearch")
    .value
    .toLowerCase();

    const properties =
    document.querySelectorAll(".property-card");



    properties.forEach((card) => {

        const location =
        card.dataset.location;

        if(location.includes(searchValue)){

            card.style.display = "block";

        }else{

            card.style.display = "none";

        }

    });

});

</script>
</body>
</html>