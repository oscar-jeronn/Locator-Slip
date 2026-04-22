<?php
require('database.php');

?>
<?php include('includes/sidebar.php'); ?>


<!-- Start of Sidebar -->
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-light border-end" id="sidebar-wrapper">
        <div class="sidebar-heading d-flex align-items-center justify-content-center py-4">
            <!-- Brand logo and name -->
            <img src="icons/logo.jpg" alt="Website Logo" style="width: 50px; height: 40px;">
            <span class="fs-3 fw-bold ms-2">Locator Slip Online</span>
        </div>
        <div class="list-group list-group-flush">
            <!-- Task section -->
            <?php if (isset($_SESSION['account_id'])) { ?>
                <a href="#slipSubmenu" class="list-group-item list-group-item-action bg-light d-flex justify-content-between align-items-center" data-bs-toggle="collapse" aria-expanded="false">
                    <span><i class="fa-solid fa-list-check me-2"></i>Slip</span>
                    <i class="fa-solid fa-chevron-down" id="slipIcon"></i>
                </a>
                <div class="collapse" id="slipSubmenu">
                    <a href="createSlip.php" class="list-group-item list-group-item-action bg-light">Create Slip</a>
                    <a href="alltaskAdmin.php" class="list-group-item list-group-item-action bg-light">Approved Slip</a>
                </div>
                
                <!-- Account section -->
                <a href="#accountSubmenu" class="list-group-item list-group-item-action bg-light d-flex justify-content-between align-items-center" data-bs-toggle="collapse" aria-expanded="false">
                    <span><i class="fa-solid fa-user me-2"></i>Account</span>
                    <i class="fa-solid fa-chevron-down" id="accountIcon"></i>
                </a>
                <div class="collapse" id="accountSubmenu">
                    <a href="addAccount.php" class="list-group-item list-group-item-action bg-light">Create Account</a>
                    <a href="memberlist.php" class="list-group-item list-group-item-action bg-light">Account List</a>
                </div>
            <?php } ?>

            <!-- About page -->
            <a href="about.php" class="list-group-item list-group-item-action bg-light">
                <i class="fa-solid fa-circle-info me-2"></i>About
            </a>

            <!-- Login section -->
            <?php if (!isset($_SESSION['username'])) { ?>
                <a href="index.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fa-solid fa-user me-2"></i>Login
                </a>
            <?php } ?>
        </div>
    </div>

    <!-- Page content -->
    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <button class="btn btn-primary" id="menu-toggle"><i class="fa-solid fa-bars"></i></button>
                <?php if (isset($_SESSION['account_id'])) { ?>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown d-flex align-items-center">
                            <span class="me-2 fw-bold"><?= $_SESSION['account_fullname'] ?></span>
                            <a href="#" id="userDropdown" data-bs-toggle="dropdown" class="nav-link">
                                <img src="profileImages/<?= $_SESSION['profile_img'] ?>" class="rounded-circle" alt="Profile" style="width: 40px; height: 40px;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="home.php">Home</a></li>
                                <li><a class="dropdown-item" href="myProfile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                <?php } ?>
            </div>
        </nav>

        <!-- Add your page content here -->
        
        

    </div>
</div>
<!-- End of Sidebar and Page content -->



<style>
    
</style>
