<?php

session_start();

include "config.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

$seller_id = $_SESSION['user_id'];

$query = "SELECT enquiries.*, properties.title

FROM enquiries

JOIN properties

ON enquiries.property_id = properties.id

WHERE enquiries.seller_id='$seller_id'

ORDER BY enquiries.id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Seller Enquiries</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet"
href="css/style.css">

</head>

<body class="bg-light">

<div class="container py-5">

<h2 class="fw-bold mb-4">
Buyer Enquiries
</h2>

<div class="table-responsive">

<table class="table table-bordered align-middle bg-white">

<thead class="table-dark">

<tr>

<th>Property</th>
<th>Buyer Name</th>
<th>Email</th>
<th>Phone</th>
<th>Message</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['buyer_name']; ?>
</td>

<td>
<?php echo $row['buyer_email']; ?>
</td>

<td>
<?php echo $row['buyer_phone']; ?>
</td>

<td>
<?php echo $row['message']; ?>
</td>

<td>
<?php echo $row['created_at']; ?>
</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<a href="seller-dashboard.php"
   class="btn btn-dark mt-4">

Back to Dashboard

</a>

</div>

</body>
</html>