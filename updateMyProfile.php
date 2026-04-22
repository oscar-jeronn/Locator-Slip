<?php
session_start();
?>
<?php include('includes/header.php'); ?>

<!-- Include Font Awesome CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1">
            <div class="container">
                <?php
                require('database.php');

                // Get account ID from query parameter
                $account_id = $_GET['account_id'];

                // Fetch data for the specified account
                $accountListQuery = "SELECT * FROM accounts 
                                    JOIN designations ON accounts.designation_id = designations.designation_id 
                                    WHERE accounts.account_id = '$account_id'";
                $accountListrun = mysqli_query($conn, $accountListQuery);

                if ($accountData = mysqli_fetch_assoc($accountListrun)) {
                    $account_id = $accountData['account_id'];
                    $account_fullname = $accountData['account_fullname'];
                    $designation_id = $accountData['designation_id'];
                    $designation_name = $accountData['designation_name']; // Added designation name
                    $contact_no = $accountData['contact_no'];
                    $address = $accountData['address'];
                    $email = $accountData['email'];
                    $username = $accountData['username'];
                    $password = $accountData['password'];
                    $profile_img = $accountData['profile_img'];
                ?>
                    <div class="card mb-4 shadow mt-5">
                        <div class="card-body">
                            <h3 class="card-title">My Information</h3>
                            <form action="updateMyProfileAction.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="account_id" value="<?= $account_id; ?>">

                                <div class="mb-3">
                                    <label for="firstname" class="form-label">Fullname</label>
                                    <input type="text" class="form-control" id="firstname" name="firstname" value="<?= $account_fullname; ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="designation_id" class="form-label">Designation</label>
                                    <select name="designation_id" class="form-select" required>
                                        <?php
                                        $sql_display_position = "SELECT * FROM designations";
                                        $sql_display_position_run = mysqli_query($conn, $sql_display_position);
                                        foreach ($sql_display_position_run as $display_position) {
                                            // Check if the designation ID matches the account's designation ID
                                            $selected = ($display_position['designation_id'] == $designation_id) ? 'selected' : '';
                                        ?>
                                            <option value="<?= $display_position['designation_id'] ?>" <?= $selected ?>>
                                                <?= $display_position['designation_name'] ?>
                                            </option>
                                        <?php }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="contact_no" class="form-label">Contact number</label>
                                    <input type="text" class="form-control" id="contact_no" name="contact_no" value="<?= $contact_no; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" value="<?= $address; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= $email; ?>" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?= $username ?>" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control" value="<?= $password ?>">
                                        <div class="input-group-append">
                                            <span class="input-group-text eye-icon" onclick="togglePassword()">
                                                <i class="fas fa-eye" id="toggleIcon"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="profile_img" class="form-label">Change profile picture</label>
                                    <input type="file" class="form-control" id="profile_img" name="profile_img">
                                    <?php if ($profile_img): ?>
                                        <label for="">Current picture:</label>
                                        <img src="profileImages/<?= $profile_img; ?>" class="mt-2" style="width: 200px; height: 200px; object-fit: cover;">
                                        <input type="hidden" name="profile_old" value="<?= $profile_img ?>">
                                    <?php endif; ?>
                                </div>

                                <!-- Centered buttons -->
                                <div class="d-flex justify-content-center mt-5">
                                    <button type="submit" class="btn btn-primary mx-2">Update profile</button>
                                    <a href="javascript:history.back()" class="btn btn-secondary mx-2">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php
                } else {
                    echo "<p class='alert alert-danger'>No data found for this account.</p>";
                }
                ?>
            </div>
        </main>
    </div>
</div>

<!-- Add custom CSS to hide the background of the eye icon -->
<style>
    .eye-icon {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        margin-left: 10px;
        margin-top: 7px;
    }

    .eye-icon i {
        color: #000; /* You can change the color if needed */
    }

    /* Custom styles to center buttons */
    .btn {
        min-width: 150px;
    }
</style>

<script>
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        // Toggle the type attribute of the password field
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

<?php include('includes/footer.php'); ?>
