<?php include 'config.php'; ?>
<?php

include 'config.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];

    $email = $_POST['email'];

    $phone = $_POST['phone'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = $_POST['role'];


    $sql = "INSERT INTO users(name, email, password, role)

            VALUES('$name', '$email', '$password', '$role')";


    if(mysqli_query($conn, $sql)){

        echo "<script>

                alert('Registration Successful');

                window.location.href='login.php';

              </script>";

    }

    else{

        echo "<script>

                alert('Registration Failed');

              </script>";

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - SREMS</title>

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
                                    Create Account
                                </h1>

                                <p class="mt-3">
                                    Join the Smart Real Estate Management System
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
                                Register
                            </h2>

                            <p class="text-secondary">
                                Create your new account
                            </p>

                        </div>


<form method="POST">

    <!-- Full Name -->
    <div class="mb-3">

        <label class="form-label">
            Full Name
        </label>

        <input type="text"
               name="name"
               class="form-control form-control-lg"
               placeholder="Enter your full name"
               required>

    </div>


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


    <!-- Phone -->
    <div class="mb-3">

        <label class="form-label">
            Phone Number
        </label>

        <input type="text"
               name="phone"
               class="form-control form-control-lg"
               placeholder="Enter phone number"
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
               placeholder="Create password"
               required>

    </div>


    <!-- Role -->
    <div class="mb-4">

        <label class="form-label">
            Register As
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

        </select>

    </div>


    <!-- Register Button -->
    <button type="submit"
            name="register"
            class="btn btn-custom w-100 py-3">

        Create Account

    </button>

</form>


                        <div class="text-center mt-4">

                            <p>
                                Already have an account?

                                <a href="login.php"
                                   class="text-warning fw-bold">

                                    Login

                                </a>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <script src="js/main.js"></script>
</body>
</html>