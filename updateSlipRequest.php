<?php
session_start();
require('database.php');

// Ensure slip_count is correctly set from POST or GET
if (isset($_POST['view_slip'])) {
    $slip_count = $_POST['slip_count'];
} elseif (isset($_GET['slip_count'])) {
    $slip_count = $_GET['slip_count'];
}

// Query to fetch the slip data

// if $slip_count is empty
if (empty($slip_count)) {
    // leave empty
} else {
    $getDatafromSlip = "SELECT * FROM slip 
                    JOIN accounts ON slip.account_id = accounts.account_id 
                    JOIN designations ON accounts.designation_id = designations.designation_id 
                    WHERE slip.slip_count  = '$slip_count'";
    $result = mysqli_query($conn, $getDatafromSlip);

    if ($slipData = mysqli_fetch_assoc($result)) {
        $account_fullname = $slipData['account_fullname'];
        $control_no = $slipData['control_no'];
        $date_created = $slipData['date_created'];
        $account_id = $slipData['account_id'];
        $designation_id = $slipData['designation_id'];
        $designation_name = $slipData['designation_name'];
        $purpose = $slipData['purpose'];
        $destination = $slipData['destination'];
        $nature_travel = $slipData['nature_travel'];
        $departure_time = $slipData['departure_time'];
        $arrival_time = $slipData['arrival_time'];
        $hr_approval = $slipData['hr_approval'];
        $guard_approval = $slipData['guard_approval'];
        $rejection_reason = $slipData['rejection_reason'];
    }
}


// If the form is submitted to update the slip
if (isset($_POST['create_slip'])) {
    $slip_count = $_POST['slip_count'];
    $hr_approval = $_POST['hr_approval'];
    $guard_approval = "Pending";
    $rejection_reason = $_POST['rejection_reason'];

    // Update the hr_approval in the slip table
    $updateSlip = "UPDATE slip SET hr_approval = '$hr_approval', guard_approval = '$guard_approval',  rejection_reason = '$rejection_reason' WHERE slip_count = '$slip_count'";

    $result = mysqli_query($conn, $updateSlip);

    if ($result) {
        echo "<script>alert('Locator slip approved!');</script>";
        echo "<script>window.location.href='viewAllRequestHR.php';</script>";
    } else {
        echo "<script>alert('Failed to update slip.');</script>";
    }
}
?>

<?php include('includes/header.php'); ?>
<div class="wrapper d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-2 py-1">
            <div class="container d-flex justify-content-center">
                <div class="card p-4 mt-3 shadow" style="width: 100%; max-width: 600px;">
                    <form action="" method="post" class="needs-validation" novalidate>
                        <!-- Title for the form -->
                        <h2 class="text-center mb-4">Update Faculty Locator Slip</h2>

                        <div class="mb-3">
                            <!-- Auto-generate control number -->
                            <label for="control_no" class="form-label">Control number</label>
                            <input type="text" class="form-control" name="control_no" value="<?php echo $control_no; ?>" readonly>
                            <input type="hidden" name="slip_count" value="<?= $slip_count; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="date_created" class="form-label">Date</label>
                            <input type="text" class="form-control" name="date_created" value="<?= $date_created ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="account_id" class="form-label">Name of Personnel</label>
                            <input type="text" class="form-control" value="<?= $account_fullname; ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="designation_id" class="form-label">Designation</label>
                            <input type="hidden" class="form-control" name="designation_id" value="<?= $designation_id ?>" readonly>
                            <input type="text" class="form-control" value="<?= $designation_name ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="purpose" class="form-label">Purpose of travel/Going out</label>
                            <textarea name="purpose" class="form-control" id="purpose" cols="30" rows="4" readonly><?= $purpose ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="destination" class="form-label">Specific Destination</label>
                            <input type="text" class="form-control" name="destination" value="<?= $destination ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="nature_travel" class="form-label">Nature of travel</label>
                            <input type="text" class="form-control" value="<?= $nature_travel ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="departure_time" class="form-label">Time of departure</label>
                            <input type="time" class="form-control" name="departure_time" value="<?= $departure_time ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="arrival_time" class="form-label">Time of Arrival</label>
                            <input type="time" class="form-control" name="arrival_time" value="<?= $arrival_time ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="hr_approval" class="form-label">Status</label>
                            <select name="hr_approval" class="form-select" required>
                                <option value="Pending" <?= $hr_approval == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Approved" <?= $hr_approval == 'Approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="Rejected" <?= $hr_approval == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="purpose" class="form-label">If rejected, specify reason (optional):</label>
                            <textarea name="rejection_reason" class="form-control" id="purpose" cols="30" rows="4"><?= $rejection_reason ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" name="create_slip">Update Slip</button>
                        <button type="reset" class="btn btn-secondary w-100 mt-2">Reset</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>