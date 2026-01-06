<?php
    include 'header.php';
    include 'db_connect.php';
    $user=get_profile($conn, $_SESSION['user']['id']);

?>


                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Change Profile</h1>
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
                        <div class="col-md-12 mb-4">
                            <div>
                                <h4>Basic Details</h4>
                            </div>
                            <form method="POST" action="change_profile_process.php">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="" name="change_fname" placeholder="Change Your Name" value="<?php echo $_SESSION['user']['fname']?>" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="" name="change_lname" placeholder="Change Your Last Name" value="<?php echo $_SESSION['user']['lname']?>" required>
                                </div>
                                <!-- <div class="form-group">
                                    <label for="confirm_password">Confirm Password</label>
                                    <input type="password" class="form-control" id="" name="confirm_password" required>
                                </div> -->
                                <button type="submit" class="btn btn-primary">Change Profile</button>
                            </form>
                        </div> 



                        <?php
                            if($user != 0){
                                ?>
                                <div class="col-md-12">
                                    <div>
                                        <h4>Update Optional Details</h4>
                                    </div>
                                    <form method="POST" action="profile_create_process.php" enctype="multipart/form-data">
                                        <div class="m-2">
                                            <label for="photo">Change Your Profile Photo</label>
                                            <img src="<?php if($user != 0 && $user['photo'] !=null){echo "{$user['photo']}";} else {echo 'img/undraw_profile.svg';} ?>" alt="No image" width="100px" height="100px">
                                        </div>
                                        <div class="form-group">
                                            <input type="file" class="form-control" id="" name="photo"  required>
                                        </div>
                                        <div class="form-group">
                                            <textarea type="address" class="form-control" name="address" placeholder="Change Your Address..."  required><?php if($user != 0 && $user['address'] !=null){echo "{$user['address']}";} ?></textarea>
                                        </div>
                                        <!-- <div class="form-group">
                                            <label for="confirm_password">Confirm Password</label>
                                            <input type="password" class="form-control" id="" name="confirm_password" required>
                                        </div> -->
                                        <button type="submit" class="btn btn-primary">Change Profile</button>
                                    </form>
                                </div>
                                <?php
                                } else {
                                    ?>
                                    <div class="col-md-12">
                                            <div>
                                                <h4>Create Optional Details</h4>
                                            </div>
                                            <form method="POST" action="profile_create_process.php" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label for="photo">Upload Your Profile Photo</label>
                                                    <input type="file" class="form-control" id="" name="photo" required>
                                                </div>
                                                <div class="form-group">
                                                    <textarea type="address" class="form-control" name="address" placeholder="Change Your Address..."  required></textarea>
                                                </div>
                                                <!-- <div class="form-group">
                                                    <label for="confirm_password">Confirm Password</label>
                                                    <input type="password" class="form-control" id="" name="confirm_password" required>
                                                </div> -->
                                                <button type="submit" class="btn btn-primary">Create Profile</button>
                                            </form>
                                   </div>
                                    <?php
                                    }
                        ?>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php
    include 'footer.php';
?>