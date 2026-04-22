<?php
session_start();
require('database.php');

// Check if slip_count is available and valid
if (isset($_POST['slip_count'])) {
    $slip_count = $_POST['slip_count'];

    // Fetch the specific data from slip
    $getDatafromSlip = "SELECT * FROM slip 
                        JOIN accounts ON slip.account_id = accounts.account_id 
                        JOIN designations ON accounts.designation_id = designations.designation_id 
                        WHERE slip.slip_count  = '$slip_count'";
    $result = mysqli_query($conn, $getDatafromSlip);

    // Fetch slip data
    if ($result && mysqli_num_rows($result) > 0) {
        $slipData = mysqli_fetch_assoc($result);
        $slip_count =  $slipData['slip_count'];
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
    } else {
        echo "<script>alert('No slip found for this slip count.');</script>";
        echo "<script>window.location.href='allApprovedSlip.php';</script>";
    }
}

// Handle form submission for updating the slip
if (isset($_POST['create_slip'])) {
    $slip_count = $_POST['slip_count'];
    $guard_approval = $_POST['guard_approval'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    
    // Update slip data
    $updateSlip = "UPDATE slip 
                   SET departure_time = '$departure_time', arrival_time = '$arrival_time', guard_approval = '$guard_approval' 
                   WHERE slip_count = '$slip_count'";
    $result = mysqli_query($conn, $updateSlip);

    if ($result) {
        echo "<script>alert('Locator slip updated successfully!');</script>";
        echo "<script>window.location.href='viewAllRequestGuard.php';</script>";
    } else {
        echo "<script>alert('Error updating the slip.');</script>";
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
                            <input type="hidden" name="slip_count" value="<?=$slip_count?>">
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
                            <div class="invalid-feedback">Please enter the purpose of travel.</div>
                        </div>

                        <div class="mb-3">
                            <label for="destination" class="form-label">Specific Destination</label>
                            <input type="text" class="form-control" name="destination" value="<?= $destination ?>" readonly>
                            <div class="invalid-feedback">Please enter the destination.</div>
                        </div>

                        <div class="mb-3">
                            <label for="nature_travel" class="form-label">Nature of travel</label>
                            <input type="text" name="" id="" class="form-control" value="<?= $nature_travel ?>" readonly>
                            <div class="invalid-feedback">Please select the nature of travel.</div>
                        </div>

                        <div class="mb-3">
                            <label for="departure_time" class="form-label">Time of departure</label>
                            <input type="time" class="form-control" name="departure_time" id="departure_time" value="<?= $departure_time ?>" required>
                            <div class="invalid-feedback">Please select the departure time.</div>
                        </div>

                        <div class="mb-3">
                            <label for="arrival_time" class="form-label">Time of Arrival</label>
                            <input type="time" class="form-control" name="arrival_time" id="arrival_time" value="<?= $arrival_time ?>" required>
                            <div class="invalid-feedback">Please select the arrival time.</div>
                        </div>

                        <div class="mb-3">
                            <label for="guard_approval" class="form-label">Status</label>
                            <select name="guard_approval" class="form-select" required>
                                <option value="Pending" <?= ($guard_approval == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="Completed" <?= ($guard_approval == 'Completed') ? 'selected' : '' ?>>Completed</option>
                                <option value="Rejected" <?= ($guard_approval == 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                            </select>
                            <div class="invalid-feedback">Please select the status of slip.</div>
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
