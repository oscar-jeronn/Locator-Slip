<?php
session_start();
require('database.php');

if (!isset($_SESSION['account_id'])) {
    echo "<script>alert('You are not logged in!');</script>";
    echo "<script>window.location.href='index.php';</script>";
}

if (isset($_POST['view_profileBtn']))
    $account_id = $_POST['account_id'];

$getAccountData = "SELECT * FROM accounts JOIN designations ON accounts.designation_id = designations.designation_id WHERE account_id = '$account_id'";
$result = mysqli_query($conn, $getAccountData);
foreach ($result as $accountData) {
    $account_id = $accountData['account_id'];
    $account_fullname = $accountData['account_fullname'];
    $designation_name = $accountData['designation_name'];
    $contact_no = $accountData['contact_no'];
    $address = $accountData['address'];
    $email = $accountData['email'];
    $username = $accountData['username'];
    $password = $accountData['password'];
    $profile_img = $accountData['profile_img'];
}
?>

<?php include('includes/header.php'); ?>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white text-center">
                                <h2 class="mb-0">Faculty Profile</h2>
                            </div>
                            <div class="card-body text-center">
                                <img src="profileImages/<?= $profile_img ?>" alt="Profile Image" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">

                                <h3 class="mt-3"><?= $account_fullname ?></h3>
                                <p class="text-muted"><?= $designation_name ?></p>

                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Contact Number:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= $contact_no ?></p>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 text-left">
                                        <strong>Address:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= $address ?></p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 text-left">
                                        <strong>Email:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= $email ?></p>
                                    </div>
                                </div>

                                <?php if ($_SESSION['designation_name'] == 'HR Officer') { ?>
                                <div class="row">
                                    <div class="col-md-6 text-left">
                                        <strong>Username:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= $username ?></p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 text-left">
                                        <strong>Password:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= $password ?></p>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
