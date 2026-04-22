<?php
session_start(); 

include('database.php');

if (isset($_POST['registerBtn'])) {


    $account_fullname = mysqli_real_escape_string($conn, $_POST['account_fullname']);
   
    $designation_id = mysqli_real_escape_string($conn, $_POST['designation_id']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $file_name = $_FILES['user_img']['name'];
    $tempname = $_FILES['user_img']['tmp_name'];
    $folder = 'profileImages/' . basename($file_name);

    if (move_uploaded_file($tempname, $folder)) {
        $query = "INSERT INTO `accounts`(`account_fullname`, `designation_id`, `contact_no`, `address`, `email`, `username`, `password`, `profile_img`) VALUES ('$account_fullname','$designation_id','$contact_no','$address','$email','$username','$password','$file_name')";
        $query_run = mysqli_query($conn, $query);

        if ($query_run) {
            echo "
            <script>
                alert('Successfully registered!');
                window.location.href = 'facultyList.php';
            </script>
        ";
        } else {
            echo "Registration failed!";
        }
    } else {
        echo "Failed to upload image.";
    }
}
?>

<?php include('includes/header.php'); ?>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1">
            <div class="container-fluid">
                <div class="row d-flex justify-content-center">
                    <div class="col-md-6 mt-5">
                        <div class="card shadow-lg p-4">
                            <h2 class="text-center mb-4">New faculty</h2>
                            <form action="" method="post" enctype="multipart/form-data">
                                
                                <div class="form-group mb-3">
                                    <label for="firstname" class="form-label">Fullname</label>
                                    <input type="text" name="account_fullname" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="designation_id" class="form-label">Designation</label>
                                    <select name="designation_id" class="form-select" required>
                                        <?php
                                        $sql_display_position = "SELECT * FROM designations";
                                        $sql_display_position_run = mysqli_query($conn, $sql_display_position);
                                        foreach ($sql_display_position_run as $display_position) { ?>
                                            <option value="<?= $display_position['designation_id'] ?>"><?= $display_position['designation_name'] ?></option>
                                        <?php }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="contact_no" class="form-label">Contact Number</label>
                                    <input type="text" name="contact_no" class="form-control" required>
                                </div>
                                

                                <div class="form-group mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                               

                                <div class="form-group mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="user_img" class="form-label">Profile Picture</label>
                                    <input type="file" name="user_img" class="form-control" required>
                                </div>

                                <div class="d-flex justify-content-center">
                                    <button type="submit" class="btn btn-success me-3" name="registerBtn">Add account</button>
                                    <button type="reset" class="btn btn-danger">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
