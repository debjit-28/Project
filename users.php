<?php
    include 'header.php';
    include 'db_connect.php';

?>


                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Users</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                          <table class="table">
                            <thead>
                                <tr>
                                <th scope="col">First Name</th>
                                <th scope="col">Last Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $user_query = "SELECT `fname`,`lname`,`email`,`date` FROM `users`";
                                    $user_query = mysqli_query($conn, $user_query);
                                    if(mysqli_num_rows($user_query)>0){
                                        while($data = mysqli_fetch_assoc($user_query)){
                                            echo "<tr>
                                                    <th scope='row'>{$data['fname']}</th>
                                                    <td>{$data['lname']}</td>
                                                    <td>{$data['email']}</td>
                                                    <td>{$data['date']}</td>
                                                </tr>";
                                        }
                                    }
                                ?>
                            </tbody>
                            </table>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<?php
    include 'footer.php';
?>
 