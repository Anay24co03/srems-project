<?php

session_start();

include("config.php");

$query = mysqli_query($conn, "SELECT * FROM properties");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Manage Listings - SREMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
                    <a href="seller-dashboard.php">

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
                    <a href="#" class="active">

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



    <!-- Main -->
    <main class="dashboard-main">

        <!-- Topbar -->
        <div class="dashboard-topbar">

            <h2 class="fw-bold">
                Manage Listings
            </h2>

            <a href="add-property.php"
               class="btn btn-custom">

                Add New Property

            </a>

        </div>



        <!-- Table -->
        <div class="listing-table-container mt-4">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>Property</th>
                            <th>Location</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    while($row = mysqli_fetch_assoc($query))
                    {

                    ?>

                    <tr>

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <img src="uploads/<?php echo $row['image']; ?>"
                                     class="listing-image"
                                     style="width:100px;
                                            height:80px;
                                            object-fit:cover;
                                            border-radius:10px;"
                                     alt="Property">

                                <div>

                                    <h6 class="fw-bold mb-1">

                                        <?php echo $row['title']; ?>

                                    </h6>

                                    <small class="text-secondary">

                                        <?php echo $row['property_type']; ?>

                                    </small>

                                </div>

                            </div>

                        </td>

                        <td>

                            <?php echo $row['location']; ?>

                        </td>

                        <td class="fw-bold text-warning">

                            ₹<?php echo $row['price']; ?>

                        </td>

                        <td>

                            <?php

                            if($row['status'] == "Approved")
                            {
                                echo "<span class='badge bg-success'>Approved</span>";
                            }
                            else
                            {
                                echo "<span class='badge bg-warning text-dark'>Pending</span>";
                            }

                            ?>

                        </td>

                        <td>

                            <a href="edit-property.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-primary btn-sm">

                                Edit

                            </a>

                            <a href="delete-property.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<script src="js/main.js"></script>

</body>
</html>