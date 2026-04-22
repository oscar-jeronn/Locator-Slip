<?php
session_start();
require('database.php');

if (!isset($_SESSION['account_id'])) {
    echo "<script>alert('You are not logged in!');</script>";
    echo "<script>window.location.href='index.php';</script>";
}

if (isset($_POST['view_slip'])) {
    $slip_count = $_POST['slip_count'];
}

$getSlipData = "SELECT * FROM slip JOIN accounts ON slip.account_id = accounts.account_id JOIN designations ON slip.designation_id = designations.designation_id WHERE slip_count = '$slip_count'";
$result = mysqli_query($conn, $getSlipData);
$slipData = mysqli_fetch_assoc($result);

if ($slipData) {
    $slip_count = $slipData['slip_count'];
    $control_no = $slipData['control_no'];
    $date_created = $slipData['date_created'];
    $designation_name = $slipData['designation_name'];
    $purpose = $slipData['purpose'];
    $destination = $slipData['destination'];
    $nature_travel = $slipData['nature_travel'];
    $departure_time = $slipData['departure_time'];
    $arrival_time = $slipData['arrival_time'];
    $hr_approval = $slipData['hr_approval'];
    $guard_approval = $slipData['guard_approval'];
    $rejection_reason = $slipData['rejection_reason'];

    $account_fullname = $slipData['account_fullname'];
    $profile_img = $slipData['profile_img'];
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
                                <h2 class="mb-0">Faculty Slip Info</h2>
                            </div>
                            <div class="card-body text-center">
                                <img src="profileImages/<?= htmlspecialchars($profile_img) ?>" alt="Profile Image" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">

                                <h3 class="mt-3"><?= htmlspecialchars($account_fullname) ?></h3>
                                <p class="text-muted"><?= htmlspecialchars($designation_name) ?></p>

                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Slip control number:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($control_no) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Date filed:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($date_created) ?></p>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Purpose:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($purpose) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Destination:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($destination) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Nature of travel:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($nature_travel) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Departure time:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($departure_time) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Arrival time:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($arrival_time) ?></p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>HR:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($hr_approval) ?></p>
                                    </div>
                                </div>

                                <?php if ($hr_approval === 'Rejected'): ?>
                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Reason for rejection:</strong> 
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p class="text-danger"><?= htmlspecialchars($rejection_reason) ?></p>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="row mt-4">
                                    <div class="col-md-6 text-left">
                                        <strong>Guard:</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <p><?= htmlspecialchars($guard_approval) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
