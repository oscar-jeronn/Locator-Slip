<?php
session_start();
require('database.php');

// Assuming you have the `account_id` stored in the session
$account_fullname = $_SESSION['account_fullname']; // Replace with actual account ID retrieval logic
$account_id = $_SESSION['account_id'];
$designation_id = $_SESSION['designation_id'];
// Generate control number with format: year, month, day, time, account_id
$control_no = date('YmdHis') . $account_id; // Example: 202409251530451

// Generate designation based on login user
$getDesignationSql = "SELECT * from accounts JOIN  designations ON accounts.designation_id = designations.designation_id WHERE accounts.account_id = '$account_id'";
$result = mysqli_query($conn, $getDesignationSql);
foreach($result as  $row) {
    $designation_name = $row['designation_name'];
  
}



if(isset($_POST['create_slip'])){
    $control_no = $_POST['control_no'];
    $date_created = date('m-d-Y'); // Current date in Y-m-d format
    $account_id = $_SESSION['account_id'];
    $designation_id = $_POST['designation_id'];
    $purpose = $_POST['purpose'];
    $destination = $_POST['destination'];
    $nature_travel = $_POST['nature_travel'];
    $departure_time = "";
    $arrival_time = "";
    $hr_approval = "Pending";
    $guard_approval = "";
    $rejection_reason = "";
    
    $insertSlipSql = "INSERT INTO `slip` (`control_no`, `date_created`, `account_id`, `designation_id`, `purpose`, `destination`, `nature_travel`, `departure_time`, `arrival_time`,`hr_approval`,`guard_approval`,`rejection_reason`) 
    VALUES ('$control_no', '$date_created', '$account_id', '$designation_id', '$purpose', '$destination', '$nature_travel', '$departure_time', '$arrival_time','$hr_approval','$guard_approval','rejection_reason')";
    $insertSlipResult = mysqli_query($conn, $insertSlipSql);
    
    if($insertSlipResult){
        // create alert for successfully
        echo "<script>alert('Slip created successfully.Please wait for approval.Thank you!');</script>";
        echo "<script>window.location.href='mySlipList.php';</script>";
    }
    else{
        echo "<script>alert('Error creating slip');</script>";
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
                        <h2 class="text-center mb-4">Create Locator Slip</h2>

                        <div class="mb-3">
                            <!-- Auto-generate control number -->
                            <label for="control_no" class="form-label">Control number</label>
                            <input type="text" class="form-control" name="control_no" value="<?php echo $control_no; ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="date_created" class="form-label">Date</label>
                            <input type="text" class="form-control" name="date_created" value="<?php echo date('m-d-Y'); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="account_id" class="form-label">Name of Personnel</label>
                            <input type="text" class="form-control"  value="<?php echo $account_fullname; ?>" readonly>
                          
                        </div>

                        <div class="mb-3">
                            <label for="designation_name" class="form-label">Designation</label>
                            <input type="hidden" class="form-control" name="designation_id" value="<?=$designation_id?>" readonly>
                            <input type="text" class="form-control" name="designation_name" value="<?=$designation_name?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="purpose" class="form-label">Purpose of travel/Going out</label>
                            <textarea name="purpose" class="form-control" id="purpose" cols="30" rows="4" required></textarea>
                            <div class="invalid-feedback">Please enter the purpose of travel.</div>
                        </div>

                        <div class="mb-3">
                            <label for="destination" class="form-label">Specific Destination</label>
                            <input type="text" class="form-control" name="destination" value="" required>
                            <div class="invalid-feedback">Please enter the destination.</div>
                        </div>

                        <div class="mb-3">
                            <label for="nature_travel" class="form-label">Nature of travel</label>
                            <select name="nature_travel" class="form-select" id="nature_travel" required>
                                <option value="Official">Official</option>
                                <option value="Personal">Personal</option>
                            </select>
                            <div class="invalid-feedback">Please select the nature of travel.</div>
                        </div>

                        <!-- <div class="mb-3">
                            <label for="departure_time" class="form-label">Time of departure</label>
                            <input type="time" class="form-control" name="departure_time" id="departure_time">
                            <div class="invalid-feedback">Please select the departure time.</div>
                        </div>

                        <div class="mb-3">
                            <label for="arrival_time" class="form-label">Time of Arrival</label>
                            <input type="time" class="form-control" name="arrival_time" id="arrival_time">
                            <div class="invalid-feedback">Please select the arrival time.</div>
                        </div> -->

                        <button type="submit" class="btn btn-primary w-100" name="create_slip">Create Slip</button>
                        <button type="reset" class="btn btn-secondary w-100 mt-2">Reset</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
