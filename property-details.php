<?php

include "config.php";

$id = $_GET['id'];

$query = "SELECT * FROM properties WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $row['title']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row">

<div class="col-lg-7">

<img src="uploads/<?php echo $row['image']; ?>"
     class="img-fluid rounded shadow">

</div>



<div class="col-lg-5">

<div class="card shadow border-0 p-4">

<h2 class="fw-bold mb-3">
<?php echo $row['title']; ?>
</h2>

<h3 class="text-warning fw-bold mb-4">
₹<?php echo $row['price']; ?>
</h3>

<p class="mb-3">

<i class="fa-solid fa-location-dot text-danger"></i>

<?php echo $row['location']; ?>

</p>

<p class="mb-3">

<i class="fa-solid fa-house text-primary"></i>

<?php echo $row['property_type']; ?>

</p>

<p class="mb-3">

<i class="fa-solid fa-bed text-success"></i>

<?php echo $row['bedrooms']; ?> Bedrooms

</p>

<p class="mb-3">

<i class="fa-solid fa-bath text-info"></i>

<?php echo $row['bathrooms']; ?> Bathrooms

</p>

<hr>

<h5 class="fw-bold">
Description
</h5>

<p class="text-secondary">

<?php echo $row['description']; ?>

</p>

<a href="properties.php"
   class="btn btn-dark mt-3">

Back to Properties

</a>


<hr>

<h5 class="fw-bold mt-4 mb-3">
Contact Seller
</h5>

<form action="contact-seller.php"
      method="POST">

<input type="hidden"
       name="property_id"
       value="<?php echo $row['id']; ?>">

<input type="hidden"
       name="seller_id"
       value="<?php echo $row['user_id']; ?>">

<div class="mb-3">

<input type="text"
       name="buyer_name"
       class="form-control"
       placeholder="Your Name"
       required>

</div>

<div class="mb-3">

<input type="email"
       name="buyer_email"
       class="form-control"
       placeholder="Your Email"
       required>

</div>

<div class="mb-3">

<input type="text"
       name="buyer_phone"
       class="form-control"
       placeholder="Your Phone"
       required>

</div>

<div class="mb-3">

<textarea name="message"
          class="form-control"
          rows="4"
          placeholder="Enter your message"
          required></textarea>

</div>

<button type="submit"
        name="send_enquiry"
        class="btn btn-warning w-100">

Send Enquiry

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>