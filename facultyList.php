<?php
session_start();
require('database.php');
?>

<?php include('includes/header.php'); ?>

<div class="wrapper">
    <div class="main">
        <?php include('includes/navbar.php'); ?>

        <main class="content px-4 py-3">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <h2 class="mb-4">Faculty List</h2>
                        <table class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Faculty Name</th>
                                    <th scope="col">Designation</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $getAllFacultySql = "SELECT * FROM accounts JOIN designations ON accounts.designation_id = designations.designation_id";
                                $getAllFacultyQuery = mysqli_query($conn, $getAllFacultySql);
                                foreach ($getAllFacultyQuery as $facultyData) { ?>
                                    <tr>
                                        <td><?= $facultyData['account_fullname'] ?></td>
                                        <td><?= $facultyData['designation_name'] ?></td>
                                        <td>
                                            <form action="viewFacultyProfile.php" method="post">
                                                <input type="hidden" name="account_id" value="<?= $facultyData['account_id'] ?>">
                                                <button type="submit" class="btn btn-primary btn-sm" name="view_profileBtn">View Profile</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<?php include('includes/footer.php'); ?>
