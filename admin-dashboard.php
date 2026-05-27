<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

if($_SESSION['user_role'] != "admin"){

    header("Location: login.php");

    exit();

}

include "config.php";

/* TOTAL USERS */

$user_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_users FROM users");

$user_data = mysqli_fetch_assoc($user_query);

$total_users = $user_data['total_users'];


/* TOTAL PROPERTIES */

$property_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_properties FROM properties");

$property_data = mysqli_fetch_assoc($property_query);

$total_properties = $property_data['total_properties'];


/* TOTAL SELLERS */

$seller_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_sellers
FROM users
WHERE role='seller'");

$seller_data = mysqli_fetch_assoc($seller_query);

$total_sellers = $seller_data['total_sellers'];


/* TOTAL BUYERS */

$buyer_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_buyers
FROM users
WHERE role='buyer'");

$buyer_data = mysqli_fetch_assoc($buyer_query);

$total_buyers = $buyer_data['total_buyers'];


/* TOTAL ENQUIRIES */

$enquiry_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_enquiries
FROM enquiries");

$enquiry_data = mysqli_fetch_assoc($enquiry_query);

$total_enquiries = $enquiry_data['total_enquiries'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard - SREMS</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Font Awesome -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- CSS -->

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="css/responsive.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

                    <a href="#">

                        <i class="fa-solid fa-users"></i>

                        Users

                    </a>

                </li>

                <li>

                    <a href="#">

                        <i class="fa-solid fa-building"></i>

                        Properties

                    </a>

                </li>

                <li>

                    <a href="#">

                        <i class="fa-solid fa-flag"></i>

                        Reports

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
                Admin Dashboard
            </h2>

            <div class="user-profile">

                <img src="https://i.pravatar.cc/100"
                     alt="Admin">

            </div>

        </div>

        <!-- Statistics -->

        <div class="row g-4 mt-2">

            <!-- Total Users -->

            <div class="col-md-3">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            <?php echo $total_users; ?>
                        </h3>

                        <p class="text-secondary mb-0">
                            Total Users
                        </p>

                    </div>

                    <i class="fa-solid fa-users dashboard-icon"></i>

                </div>

            </div>

            <!-- Properties -->

            <div class="col-md-3">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            <?php echo $total_properties; ?>
                        </h3>

                        <p class="text-secondary mb-0">
                            Properties
                        </p>

                    </div>

                    <i class="fa-solid fa-building dashboard-icon"></i>

                </div>

            </div>

            <!-- Sellers -->

            <div class="col-md-3">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            <?php echo $total_sellers; ?>
                        </h3>

                        <p class="text-secondary mb-0">
                            Sellers
                        </p>

                    </div>

                    <i class="fa-solid fa-user-tie dashboard-icon"></i>

                </div>

            </div>

            <!-- Buyers -->

            <div class="col-md-3">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            <?php echo $total_buyers; ?>
                        </h3>

                        <p class="text-secondary mb-0">
                            Buyers
                        </p>

                    </div>

                    <i class="fa-solid fa-user dashboard-icon"></i>

                </div>

            </div>

            <!-- Reports -->

            <div class="col-md-3">

                <div class="dashboard-card">

                    <div>

                        <h3 class="fw-bold">
                            <?php echo $total_enquiries; ?>
                        </h3>

                        <p class="text-secondary mb-0">
                            Reports
                        </p>

                    </div>

                    <i class="fa-solid fa-flag dashboard-icon"></i>

                </div>

            </div>

        </div>

        <!-- Analytics Section -->

        <section class="mt-5">

            <div class="row g-4">

                <!-- Property Analytics -->

                <div class="col-lg-8">

                    <div class="analytics-card">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h4 class="fw-bold mb-0">
                                Property Analytics
                            </h4>

                            <span class="badge bg-warning text-dark px-3 py-2">
                                2026
                            </span>

                        </div>

                        <canvas id="propertyChart"></canvas>

                    </div>

                </div>

                <!-- Recent Activity -->

                <div class="col-lg-4">

                    <div class="analytics-card">

                        <h4 class="fw-bold mb-4">
                            Recent Activity
                        </h4>

                        <div class="activity-item">

                            <div class="activity-dot"></div>

                            <div>

                                <h6 class="mb-1">
                                    New Property Added
                                </h6>

                                <small class="text-secondary">
                                    2 mins ago
                                </small>

                            </div>

                        </div>

                        <div class="activity-item">

                            <div class="activity-dot"></div>

                            <div>

                                <h6 class="mb-1">
                                    Seller Account Approved
                                </h6>

                                <small class="text-secondary">
                                    10 mins ago
                                </small>

                            </div>

                        </div>

                        <div class="activity-item">

                            <div class="activity-dot"></div>

                            <div>

                                <h6 class="mb-1">
                                    New User Registered
                                </h6>

                                <small class="text-secondary">
                                    25 mins ago
                                </small>

                            </div>

                        </div>

                        <div class="activity-item">

                            <div class="activity-dot"></div>

                            <div>

                                <h6 class="mb-1">
                                    Property Sold
                                </h6>

                                <small class="text-secondary">
                                    1 hour ago
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Recent Users -->

        <section class="mt-5">

            <h3 class="fw-bold mb-4">
                Recent Users
            </h3>

            <div class="listing-table-container">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $recent_users_query = mysqli_query($conn,
                        "SELECT * FROM users ORDER BY id DESC LIMIT 5");

                        while($user = mysqli_fetch_assoc($recent_users_query))
                        {

                        ?>

                        <tr>

                            <td>
                                <?php echo $user['name']; ?>
                            </td>

                            <td>
                                <?php echo $user['email']; ?>
                            </td>

                            <td>

                                <?php

                                if($user['role'] == "seller")
                                {
                                    echo "<span class='badge bg-warning text-dark'>Seller</span>";
                                }
                                else
                                {
                                    echo "<span class='badge bg-primary'>Buyer</span>";
                                }

                                ?>

                            </td>

                            <td>

                                <span class="badge bg-success">
                                    Active
                                </span>

                            </td>

                        </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

        <!-- Property Approval Section -->

        <section class="mt-5">

            <h3 class="fw-bold mb-4">
                Property Approval Requests
            </h3>

            <?php

            $query = "SELECT * FROM properties ORDER BY id DESC";

            $result = mysqli_query($conn, $query);

            ?>

            <div class="listing-table-container">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Image</th>
                                <th>Property</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        while($row = mysqli_fetch_assoc($result)){

                        ?>

                        <tr>

                            <td>
                                <?php echo $row['id']; ?>
                            </td>

                            <td>

                                <img src="uploads/<?php echo $row['image']; ?>"
                                     width="120"
                                     class="rounded">

                            </td>

                            <td>

                                <h6 class="fw-bold mb-1">
                                    <?php echo $row['title']; ?>
                                </h6>

                                <small class="text-secondary">
                                    <?php echo $row['property_type']; ?>
                                </small>

                            </td>

                            <td>
                                <?php echo $row['location']; ?>
                            </td>

                            <td class="fw-bold text-warning">
                                ₹<?php echo $row['price']; ?>
                            </td>

                            <td>

                                <?php

                                if($row['status'] == "Approved"){

                                    echo "<span class='badge bg-success'>Approved</span>";

                                }
                                else{

                                    echo "<span class='badge bg-warning text-dark'>Pending</span>";

                                }

                                ?>

                            </td>

                            <td>

                                <a href="approve-property.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-success btn-sm me-2">

                                    Approve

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

        </section>

    </main>

</div>

<script>

const ctx = document.getElementById('propertyChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],

        datasets: [{

            label: 'Properties Listed',

            data: [12, 19, 10, 25, 18, 30],

            borderWidth: 3,

            tension: 0.4,

            fill: true

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: true

            }

        }

    }

});

</script>

<script src="js/main.js"></script>

</body>
</html>