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
                <h2 class="my-4">My locator slip list</h2>

                <!-- Table here  -->
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Control Number</th>
                            <th>Employee Name</th>
                            <th>Date Created</th>
                            <th>HR approval</th>
                            <th>Guard approval</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                 $account_id =  $_SESSION['account_id'];

                        $getMyDataSlip = "SELECT * FROM slip JOIN accounts ON slip.account_id = accounts.account_id WHERE slip.account_id =  '$account_id' ORDER BY slip.slip_count DESC";

                        $query = mysqli_query($conn, $getMyDataSlip);
                        while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?= $row['control_no'] ?></td>
                                <td><?= $row['account_fullname'] ?></td>
                                <td><?= $row['date_created'] ?></td>
                                <td><?= $row['hr_approval'] ?></td>
                                <td><?= $row['guard_approval'] ?></td>
                                <td>
                                    <form action="viewSelectedSlip.php" method="post">
                                        <input type="hidden" name="slip_count" value="<?= $row['slip_count'] ?>">
                                        <input type="submit" value="View Slip" name="view_slip" class="btn btn-success">
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
