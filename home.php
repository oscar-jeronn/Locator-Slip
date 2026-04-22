<?php
session_start();

if (!isset($_SESSION['account_id'])) {
    echo "<script>alert('You are not logged in!');</script>";
    echo "<script>window.location.href='index.php';</script>";
}
?>

<?php include('includes/header.php'); ?>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1" style="background-image: url('profileImages/dave-hoefler-lsoogGC_5dg-unsplash.jpg'); background-size: cover; background-position: center;">
            <div class="container-fluid">
                <div class="row mt-5">
                    <!-- Card for Create Slip -->
                    <div class="col-md-4 mb-3">
                        <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='createSlip.php'">
                            <div class="card-body">
                                <div class="icon mb-3 text-primary">
                                    <i class="fas fa-plus-circle fa-3x"></i>
                                </div>
                                <h5 class="card-title">Create Slip</h5>
                                <p class="card-text">Click here to create a new slip.</p>
                            </div>
                        </div>
                    </div>
                    <!-- End of Create Slip Card -->

                    <?php if ($_SESSION['designation_name'] == 'HR Officer') { ?>
                        <!-- Card for New Faculty -->
                        <div class="col-md-4 mb-3">
                            <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='addAccount.php'">
                                <div class="card-body">
                                    <div class="icon mb-3 text-success">
                                        <i class="fas fa-user-plus fa-3x"></i>
                                    </div>
                                    <h5 class="card-title">New Faculty</h5>
                                    <p class="card-text">Click here to add a new faculty member.</p>
                                </div>
                            </div>
                        </div>
                        <!-- End of New Faculty Card -->
                    <?php } ?>

                    <?php if ($_SESSION['designation_name'] == 'HR Officer') { ?>
                        <!-- Card for Requests -->
                        <div class="col-md-4 mb-3">
                            <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='viewAllRequestHR.php'">
                                <div class="card-body">
                                    <div class="icon mb-3 text-warning">
                                        <i class="fas fa-folder-open fa-3x"></i>
                                    </div>
                                    <h5 class="card-title">Requests</h5>
                                    <p class="card-text">Click here to view all requests.</p>
                                </div>
                            </div>
                        </div>
                        <!-- End of Request Card -->
                    <?php } ?>

                    <?php if ($_SESSION['designation_name'] == 'Security Guard') { ?>
                        <!-- Card for Requests -->
                        <div class="col-md-4 mb-3">
                            <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='viewAllRequestGuard.php'">
                                <div class="card-body">
                                    <div class="icon mb-3 text-warning">
                                        <i class="fas fa-folder-open fa-3x"></i>
                                    </div>
                                    <h5 class="card-title">Requests</h5>
                                    <p class="card-text">Click here to view all requests.</p>
                                </div>
                            </div>
                        </div>
                        <!-- End of Request Card -->
                    <?php } ?>

                    <?php if ($_SESSION['designation_name'] == 'HR Officer' || $_SESSION['designation_name'] == 'Security Guard') { ?>
                        <!-- Card for Approved Slip -->
                        <div class="col-md-4 mb-3">
                            <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='allApprovedSlip.php'">
                                <div class="card-body">
                                    <div class="icon mb-3 text-danger">
                                        <i class="fas fa-check-circle fa-3x"></i>
                                    </div>
                                    <h5 class="card-title">Slip status</h5>
                                    <p class="card-text">Click here to view all Slip status.</p>
                                </div>
                            </div>
                        </div>
                        <!-- End of Approved Slip Card -->
                    <?php } ?>

                    <!-- Card for My Slip -->
                    <div class="col-md-4 mb-3">
                        <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='mySlipList.php'">
                            <div class="card-body">
                                <div class="icon mb-3 text-info">
                                    <i class="fas fa-file-invoice fa-3x"></i>
                                </div>
                                <h5 class="card-title">My Slips</h5>
                                <p class="card-text">Click here to view your slips.</p>
                            </div>
                        </div>
                    </div>


                    <?php if ($_SESSION['designation_name'] == 'HR Officer') { ?>
                        <div class="col-md-4 mb-3">
                            <div class="card text-center shadow" style="cursor: pointer; background-color: rgba(255, 255, 255, 0.5);" onclick="window.location.href='facultyList.php'">
                                <div class="card-body">
                                    <div class="icon mb-3 text-dark">
                                        <i class="fas fa-chalkboard-teacher fa-3x"></i>
                                    </div>
                                    <h5 class="card-title">Faculty</h5>
                                    <p class="card-text">Click here to view the faculty list.</p>
                                </div>
                            </div>
                        </div>
                        <!-- End of Faculty Card -->
                    <?php } ?>



                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>