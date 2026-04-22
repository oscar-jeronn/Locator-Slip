<?php
session_start();
require('database.php');

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Capture form data
    $account_id = $_POST['account_id'];
    $account_fullname = $_POST['firstname']; // Ensure the field name matches the form input name
    $designation_id = $_POST['designation_id'];
    $contact_no = $_POST['contact_no'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    
  

    // Update the session with the account ID (optional)
    $_SESSION['updateInfo'] = $account_id;

    // Handle the profile image upload
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $profile_img = $_FILES['profile_img'];
        $target_dir = "profileImages/";
        $target_file = $target_dir . basename($profile_img["name"]);
        
        // Move the uploaded file to the target directory
        if (move_uploaded_file($profile_img["tmp_name"], $target_file)) {
            // Update the account with the profile image
            $updateQuery = "UPDATE accounts SET 
                account_fullname = '$account_fullname',
                designation_id = '$designation_id',
                contact_no = '$contact_no',
                address = '$address',
                email = '$email',
                username = '$username',
                password = '$password',
                profile_img = '" . basename($profile_img["name"]) . "'
                WHERE account_id = '$account_id'";
            mysqli_query($conn, $updateQuery);
            $_SESSION['profile_img'] =  basename($profile_img["name"]);

        }
    } else {
        // Update the account without changing the profile image
        $updateQuery = "UPDATE accounts SET 
            account_fullname = '$account_fullname',
            designation_id = '$designation_id',
            contact_no = '$contact_no',
            address = '$address',
            email = '$email',
            username = '$username',
            password = '$password'
            WHERE account_id = '$account_id'";
        mysqli_query($conn, $updateQuery);
    }

    // Redirect to the view member info page
    echo "<script>alert('Update successfully!');</script>";
                echo "<script>window.location.href='myProfile.php';</script>";
    exit;
}
?>
