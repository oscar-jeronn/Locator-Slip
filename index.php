<?php
session_start();

if (isset($_SESSION['account_id'])) {
    header('Location: home.php');
}

if (isset($_POST['loginBtn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    document.getElementById("error").innerText = "All fields are required.";
                });
              </script>';
    } else {
        require('database.php');
        $query = "SELECT * FROM accounts JOIN designations ON accounts.designation_id = designations.designation_id WHERE accounts.username = '$username' AND accounts.password = '$password'";
        $query_run = mysqli_query($conn, $query);
        if (mysqli_num_rows($query_run) == 1) {
            $user_data = mysqli_fetch_assoc($query_run);

            $_SESSION['account_id'] = $user_data['account_id'];
            $_SESSION['account_fullname'] = $user_data['account_fullname'];
            $_SESSION['designation_id'] = $user_data['designation_id'];
            $_SESSION['contact_no'] = $user_data['contact_no'];
            $_SESSION['address'] = $user_data['address'];
            $_SESSION['email'] = $user_data['email'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['designation_name'] = $user_data['designation_name'];
            $_SESSION['profile_img'] = $user_data['profile_img'];

            echo "<script>alert('Login successfully!');</script>";
            echo "<script>window.location.href='home.php';</script>";
        } else {
            echo '<script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById("error").innerText = "Incorrect username or password.";
                    });
                 </script>';
        }
    }
}
?>

<?php include('includes/header.php'); ?>
<style>
    .content {
        background: url('profileImages/dave-hoefler-lsoogGC_5dg-unsplash.jpg') no-repeat center center;
        background-size: cover;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    .row {
        margin-top: 70px;
    }
    .card {
        background-color: rgba(255, 255, 255, 0.5); /* More opaque background */
        border: none; /* Remove border */
        border-radius: 10px; /* Rounded corners */
        padding: 20px; /* Add some padding */
    }
    .footer{
      
        background-color: rgba(255, 255, 255, 0.5); /* More opaque background */
        border: none; /* Remove border */
        border-radius: 10px; /* Rounded corners */
        padding: 20px; /* Add some padding */
 
    }
    .logo {
        width: 100px; /* Adjust width */
        height: 100px; /* Adjust height */
        border-radius: 50%; /* Circular shape */
        display: block;
        margin: 0 auto 20px; /* Centering and margin below */
    }
</style>

<div class="wrapper">
    <div class="main">


        <main class="content px-2 py-1">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card shadow">
                            <div class="card-body text-center">
                                <!-- Circular Logo -->
                                <img src="icons/logo.jpg" alt="Logo" class="logo"> <!-- Update the path to your logo -->
                                <h2 class="card-title mb-4">Locator Slip Online</h2>
                                <p class="text-danger" id="error"></p>
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" name="username" id="username" class="form-control">
                                    </div>
                                    <div class="mb-3 position-relative">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" name="password" id="password" class="form-control">
                                        <span class="position-absolute" style="right: 10px; top: 55%; cursor: pointer;" id="togglePassword">
                                            <i class="fas fa-eye" id="eyeIcon"></i>
                                        </span>
                                    </div>

                                    <!-- Login Button -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success" name="loginBtn">Login</button>
                                    </div>
                                    <!-- Forgot Password link -->
                                    <div class="text-center mt-3">
                                        <a href="forgotPassword.php" class="text-decoration-none">Forgot Password?</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector("form").addEventListener("submit", function(event) {
            var username = document.getElementById("username").value;
            var password = document.getElementById("password").value;
            if (username.trim() === "" || password.trim() === "") {
                document.getElementById("error").innerText = "All fields are required.";
                event.preventDefault(); // Prevent form submission if fields are empty
            }
        });

        // Toggle password visibility
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("password");
        const eyeIcon = document.getElementById("eyeIcon");

        togglePassword.addEventListener("click", function () {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);
            eyeIcon.classList.toggle("fa-eye");
            eyeIcon.classList.toggle("fa-eye-slash");
        });
    });
</script>


