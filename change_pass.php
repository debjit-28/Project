<?php
    include 'header.php';
    include 'db_connect.php';

?>


                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Change Password</h1>
                    </div>
                      <?php
                            if(isset($_SESSION['message']) && isset($_SESSION['type'])){
                                echo "
                                    <div class='alert alert-".$_SESSION['type']." alert-dismissible fade show' role='alert'>
                                        <strong>{$_SESSION['message']}</strong>
                                            </div>";
                                            $_SESSION['message']= null;
                                            $_SESSION['type']= null;
                                        
                                    }
                        ?>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-md-8">
                            <form method="POST" action="change_pass_process.php">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" class="form-control" id="" name="current_password" required>
                                </div>
                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" class="form-control" id="" name="new_password" required>
                                </div>
                                <!-- <div class="form-group">
                                    <label for="confirm_password">Confirm Password</label>
                                    <input type="password" class="form-control" id="" name="confirm_password" required>
                                </div> -->
                                <button type="submit" class="btn btn-primary">Change Password</button>
                            </form>
                        </div>

                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php
    include 'footer.php';
?>
 