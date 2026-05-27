<?php

session_start();

include "config.php";

if(isset($_POST['send_enquiry'])){

    $property_id = $_POST['property_id'];

    $seller_id = $_POST['seller_id'];

    $buyer_name = mysqli_real_escape_string($conn, $_POST['buyer_name']);

    $buyer_email = mysqli_real_escape_string($conn, $_POST['buyer_email']);

    $buyer_phone = mysqli_real_escape_string($conn, $_POST['buyer_phone']);

    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $property_query = mysqli_query($conn,
"SELECT * FROM properties WHERE id='$property_id'");

$property_data = mysqli_fetch_assoc($property_query);

$seller_id = $property_data['user_id'];
$query = "INSERT INTO enquiries(

property_id,
seller_id,
buyer_name,
buyer_email,
buyer_phone,
buyer_message

)

VALUES(

'$property_id',
'$seller_id',
'$buyer_name',
'$buyer_email',
'$buyer_phone',
'$message'

)";

    if(mysqli_query($conn, $query)){

        echo "<script>

        alert('Enquiry Sent Successfully');

        window.location.href='properties.php';

        </script>";

    }

    else{

        echo "<script>

        alert('Failed To Send Enquiry');

        </script>";

    }

}

?>