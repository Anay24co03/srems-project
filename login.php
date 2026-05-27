
<?php

session_start();

include 'config.php';


if(isset($_POST['login'])){

    $email = $_POST['email'];

    $password = $_POST['password'];

    $role = $_POST['role'];


    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND role='$role'";

    $result = mysqli_query($conn, $sql);


    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);


        if(password_verify($password, $row['password'])){

            $_SESSION['user_id'] = $row['id'];

            $_SESSION['user_name'] = $row['name'];

            $_SESSION['user_role'] = $row['role'];


            if($role == "buyer"){

                header("Location: buyer-dashboard.php");

            }

            elseif($role == "seller"){

                header("Location: seller-dashboard.php");

            }

            elseif($role == "admin"){

                header("Location: admin-dashboard.php");

            }

            exit();

        }

        else{

            echo "<script>

                    alert('Incorrect Password');

                  </script>";

        }

    }

    else{

        echo "<script>

                alert('User Not Found');

              </script>";

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SREMS</title>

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

    <section class="login-section">

        <div class="container-fluid">

            <div class="row min-vh-100">

                <!-- Left Side -->
                <div class="col-lg-6 d-none d-lg-block p-0">

                    <div class="login-image">

                        <div class="overlay">

                            <div class="overlay-content">

                                <h1 class="fw-bold display-4">
                                    Welcome Back
                                </h1>

                                <p class="mt-3">
                                    Smart Real Estate Management System
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Right Side -->
                <div class="col-lg-6 d-flex align-items-center justify-content-center">

                    <div class="login-form-container">

                        <div class="text-center mb-4">

                            <h2 class="fw-bold">
                                Login
                            </h2>

                            <p class="text-secondary">
                                Access your account
                            </p>

                        </div>


<form method="POST">

    <!-- Email -->
    <div class="mb-3">

        <label class="form-label">
            Email Address
        </label>

        <input type="email"
               name="email"
               class="form-control form-control-lg"
               placeholder="Enter your email"
               required>

    </div>


    <!-- Password -->
    <div class="mb-3">

        <label class="form-label">
            Password
        </label>

        <input type="password"
               name="password"
               class="form-control form-control-lg"
               placeholder="Enter your password"
               required>

    </div>


    <!-- Role -->
    <div class="mb-4">

        <label class="form-label">
            Login As
        </label>

        <select name="role"
                class="form-select form-select-lg"
                required>

            <option value="">Select Role</option>

            <option value="buyer">
                Buyer
            </option>

            <option value="seller">
                Seller
            </option>

            <option value="admin">
                Admin
            </option>

        </select>

    </div>


    <!-- Login Button -->
    <button type="submit"
            name="login"
            class="btn btn-custom w-100 py-3">

        Login

    </button>

</form>


                        <div class="text-center mt-4">

                            <p>
                                Don't have an account?

                                <a href="register.php"
                                   class="text-warning fw-bold">

                                    Register

                                </a>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <script>

function loginUser(){

    let role = document.getElementById("userRole").value;

    window.location.href = role;
}

</script>
<!-- Toast -->
<div class="custom-toast"
     id="toast">

    <i class="fa-solid fa-circle-check"></i>

    Login Successful!

</div>
<script>

/* ================= LOGIN ================= */

function loginUser(){

    let role = document.getElementById("userRole").value;

    setTimeout(() => {

        window.location.href = role;

    }, 1500);

}


/* ================= TOAST ================= */

function showToast(){

    let toast = document.getElementById("toast");

    toast.classList.add("show-toast");

}

</script>
<script src="js/main.js"></script>
</body>
</html>