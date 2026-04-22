<?php session_start(); ?>
<?php include('includes/header.php'); ?>

<!-- Include Font Awesome CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
    /* Custom Design Styles */
    body {
        background-color: #f4f7fa;
        color: #333;
        font-family: 'Helvetica Neue', sans-serif;
    }
    .profile-card {
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }
    .profile-card .card-body {
        padding: 2rem;
    }
    .profile-card img {
        border-radius: 50%;
        width: 200px;
        height: 200px;
        object-fit: cover;
        margin-bottom: 1rem;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }
    .profile-card h3 {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .profile-card h5 {
        font-size: 1.2rem;
        font-weight: 400;
        color: #6c757d;
        margin-bottom: 1.5rem;
    }
    .profile-card p {
        font-size: 1rem;
        margin-bottom: 0.8rem;
        color: #555;
    }
    .profile-card .btn-primary {
        background-color: #007bff;
        border: none;
        border-radius: 30px;
        padding: 0.7rem 1.5rem;
        transition: background-color 0.3s ease;
    }
    .profile-card .btn-primary:hover {
        background-color: #0056b3;
    }
    .card-footer {
        background-color: #fff;
        border-top: none;
    }
</style>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-4">
            <div class="container">
                <?php
                require('database.php');
                $account_id = $_SESSION['account_id'];
                $officerListQuery = "SELECT * FROM accounts 
                                    JOIN designations ON accounts.designation_id = designations.designation_id 
                                    WHERE accounts.account_id = '$account_id'";
                $officerListrun = mysqli_query($conn, $officerListQuery);

                foreach ($officerListrun as $officerData) {
                    $account_id = $officerData['account_id'];
                    $account_fullname = $officerData['account_fullname'];
                    $position_name = $officerData['designation_name'];
                    $profile_img = $officerData['profile_img'];
                    $email = $officerData['email'];
                    $phone = $officerData['contact_no'];
                    $address = $officerData['address'];
                ?>
                    <div class="row justify-content-center mt-5">
                        <div class="col-lg-8">
                            <div class="card profile-card mb-5">
                                <!-- Profile Image and Info -->
                                <div class="card-body text-center">
                                    <img src="profileImages/<?= $profile_img ? $profile_img : 'icons/avatar.ico'; ?>" 
                                         alt="Profile Image" class="img-fluid">
                                    <h3 class="mt-4"><?= $account_fullname ?></h3>
                                    <h5 class="text-muted"><?= $position_name; ?></h5>
                                    <p class="card-text"><i class="fas fa-envelope icon"></i><strong>Email:</strong> <?= $email; ?></p>
                                    <p class="card-text"><i class="fas fa-phone icon"></i><strong>Phone:</strong> <?= $phone; ?></p>
                                    <p class="card-text"><i class="fas fa-map-marker-alt icon"></i><strong>Address:</strong> <?= $address; ?></p>
                                </div>

                                <!-- Footer with Button -->
                                <div class="card-footer text-center mb-5">
                                    <a href="updateMyProfile.php?account_id=<?= $account_id; ?>" class="btn btn-primary">Update Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                } ?>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
