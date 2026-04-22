<?php
session_start();
?>

<?php include('includes/header.php'); ?>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1">
            <div class="container-fluid">

                <!-- Table Title -->
                <h2 class="my-4">All faculty request</h2>

                <!-- Table here  -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Control Number</th>
                                <th>Employee Name</th>
                                <th>Date Created</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $hr_approval = "Pending";
                            $getDataSlip = "SELECT * FROM slip JOIN accounts ON slip.account_id = accounts.account_id WHERE slip.hr_approval = '$hr_approval'";
                            $query = mysqli_query($conn, $getDataSlip);
                            while ($row = mysqli_fetch_assoc($query)) { ?>
                                <tr>
                                    <td><?= $row['control_no'] ?></td>
                                    <td><?= $row['account_fullname'] ?></td>
                                    <td><?= $row['date_created'] ?></td>
                                    <td><?= $row['hr_approval'] ?></td>
                                    <td>
                                        <form action="updateSlipRequest.php" method="post">
                                            <input type="hidden" name="slip_count" value="<?= $row['slip_count'] ?>">
                                            <input type="submit" value="View Slip" name="view_slip" class="btn btn-success">
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>