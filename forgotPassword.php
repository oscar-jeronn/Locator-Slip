<?php
session_start();
require('database.php'); // Include database connection

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $gmail = $_POST['gmail'];

    if (empty($username) || empty($gmail)) {
        $error = "Both fields are required.";
    } else {
        // Query to check if the username and Gmail match in the database
        $query = "SELECT * FROM accounts WHERE username = '$username' AND email = '$gmail'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_num_rows($query_run) == 1) {
            $user_data = mysqli_fetch_assoc($query_run);
            $password = $user_data['password']; // Retrieve the stored password

            // Display the password
            $success = "Your password is: <strong>$password</strong>";
        } else {
            $error = "Username and Gmail do not match our records.";
        }
    }
}
?>

<?php include('includes/header.php'); ?>
<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1" style="background-image: url('profileImages/dave-hoefler-lsoogGC_5dg-unsplash.jpg'); background-size: cover; background-position: center;">
            <div class="container-fluid">
                <div class="row justify-content-center mt-5">
                    <div class="col-md-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <h2 class="card-title text-center mb-4">Forgot Password</h2>
                                <?php
                                if (isset($error)) {
                                    echo '<p class="text-danger text-center">'.$error.'</p>';
                                }
                                if (isset($success)) {
                                    echo '<p class="text-success text-center">'.$success.'</p>';
                                }
                                ?>
                                <form action="" method="post">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" name="username" id="username" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label for="gmail" class="form-label">Gmail</label>
                                        <input type="email" name="gmail" id="gmail" class="form-control">
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-success" name="submit">Verify account</button>
                                    </div>
                                </form>
                                <div class="text-center mt-3">
                                    <a href="index.php" class="text-decoration-none">Back to Login</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>


