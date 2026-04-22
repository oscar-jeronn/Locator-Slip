<?php
require('database.php');


// Count the number of slips with hr_status as 'Pending'
$requestSlipCountQuery = "SELECT COUNT(*) as count FROM slip WHERE hr_approval = 'Pending'";
$result = mysqli_query($conn, $requestSlipCountQuery);

// Check if the query was successful and fetch the result
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $requestSlipCount = $row['count']; // Store the count in the variable
} else {
    $requestSlipCount = 0; // Default to 0 if the query fails
}

// Count the number of slips with hr_status as 'Pending'
$guardrequestSlipCountQuery = "SELECT COUNT(*) as count FROM slip WHERE guard_approval = 'Pending'";
$guardresult = mysqli_query($conn, $guardrequestSlipCountQuery);

// Check if the query was successful and fetch the result
if ($guardresult) {
    $row = mysqli_fetch_assoc($guardresult);
    $guardrequestSlipCount = $row['count']; // Store the count in the variable
} else {
    $guardrequestSlipCount = 0; // Default to 0 if the query fails
}
?>


<!-- Start of header -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
        <!-- Brand logo and name -->
        <a class="navbar-brand d-flex align-items-center" href="home.php">
            <img src="icons/logo.jpg" alt="Website Logo" class="me-3" style="width: 50px; height: 40px;">
            <span class="fs-3 fw-bold">Locator Slip Online</span>
        </a>

        <!-- Navbar toggler for mobile view -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Task dropdown -->
                <?php if (isset($_SESSION['account_id'])) { ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="taskDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-list-check me-2"></i>Slip
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="taskDropdown">
                            <li><a class="dropdown-item" href="createSlip.php">Create Slip</a></li>
                            <?php
                            if ($_SESSION['designation_name'] == 'HR Officer') { ?>

                                <li><a class="dropdown-item" href="allApprovedSlip.php">Slip status</a></li>

                            <?php  }

                            ?>


                            <li><a class="dropdown-item" href="mySlipList.php">My Slip</a></li>


                        </ul>
                    </li>

                    <!-- Account dropdown -->
                    <?php
                    if ($_SESSION['designation_name'] == 'HR Officer') { ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user me-2"></i>Faculty
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="accountDropdown">
                            
                           
                                <li><a class="dropdown-item" href="addAccount.php">New faculty</a></li>
                                <li><a class="dropdown-item" href="facultyList.php">Faculty List</a></li>
                           
                            

                        </ul>
                    </li>
                    <?php } ?>



                    <!-- request slip start here  -->
                    <!-- Requests dropdown -->
                    <?php
                    if ($_SESSION['designation_name'] == 'HR Officer') { ?>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="requestDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-envelope me-2"></i>Request slip <span class="badge bg-danger"><?= $requestSlipCount ?></span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="requestDropdown">
                                <?php
                                $pending = "Pending";
                                $slipPending = "SELECT * FROM slip JOIN accounts ON slip.account_id = accounts.account_id WHERE slip.hr_approval = '$pending' LIMIT 8";
                                $result = mysqli_query($conn, $slipPending);
                                foreach ($result as $slipRequestData) { ?>
                                    <li><a class="dropdown-item" href="updateSlipRequestOOP.php?slip_count=<?= $slipRequestData['slip_count'] ?>">
                                            <div class="fw-bold"><?= $slipRequestData['account_fullname'] ?></div>
                                            <small class="text-muted">Date filed on &nbsp;<?= $slipRequestData['date_created'] ?></small>
                                        </a></li>
                                <?php } ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center" href="viewAllRequestHR.php">View all</a></li>
                            </ul>
                        </li>
                    <?php } ?>

                    <!-- request slip end here  -->
                    <?php
                    if ($_SESSION['designation_name'] == 'Security Guard') { ?>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="requestDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-envelope me-2"></i>Faculty slip <span class="badge bg-danger"><?= $guardrequestSlipCount ?></span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="requestDropdown">
                                <?php
                                $pending = "Pending";
                                $slipPending = "SELECT * FROM slip JOIN accounts ON slip.account_id = accounts.account_id WHERE slip.guard_approval = '$pending' LIMIT 8";
                                $result = mysqli_query($conn, $slipPending);
                                foreach ($result as $slipRequestData) { ?>

                                    <li><a class="dropdown-item" href="guardUpdateSlipOOP.php?slip_count=<?= $slipRequestData['slip_count'] ?>">
                                            <div class="fw-bold"><?= $slipRequestData['account_fullname'] ?></div>
                                            <small class="text-muted">Date filed on &nbsp;<?= $slipRequestData['date_created'] ?></small>
                                        </a>
                                    </li>

                                <?php } ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center" href="viewAllRequestGuard.php">View all</a></li>
                            </ul>
                        </li>

                    <?php }
                    ?>


                <?php } ?>
                <!-- About page link -->
                <li class="nav-item">
                    <a class="nav-link" href="about.php"><i class="fa-solid fa-circle-info me-2"></i>About</a>
                </li>

                <!-- Login link for guest users -->
                <?php if (!isset($_SESSION['username'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fa-solid fa-user me-2"></i>Login</a>
                    </li>
                <?php } ?>
            </ul>

            <!-- User info and profile dropdown for logged-in users -->
            <?php if (isset($_SESSION['account_id'])) { ?>
                <ul class="navbar-nav ms-3">
                    <li class="nav-item dropdown d-flex align-items-center">
                        <span class="me-2 fw-bold"><?= $_SESSION['account_fullname'] ?></span>
                        <a href="#" id="userDropdown" data-bs-toggle="dropdown" class="nav-link">
                            <img src="profileImages/<?= $_SESSION['profile_img'] ?>" class="rounded-circle" alt="Profile" style="width: 40px; height: 40px;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="home.php">Home</a></li>
                            <li><a class="dropdown-item" href="myProfileOOP.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            <?php } ?>
        </div>
    </div>
</nav>
<!-- End of Header -->

<style>
    /* Navbar shadow and hover effect */
    .navbar-light {
        background-color: #f8f9fa;
    }

    .navbar-nav .nav-link:hover {
        color: #0d6efd;
        transition: color 0.2s ease;
    }

    .dropdown-menu .dropdown-item:hover {
        background-color: #e9ecef;
        color: #0d6efd;
    }

    .badge {
        font-size: 0.8rem;
        vertical-align: top;
    }

    .rounded-circle {
        object-fit: cover;
    }
</style>