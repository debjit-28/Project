<!-- <?php
    include "db_connect.php";
    require "db_connect.php";
    require_once "db_connect.php";
?> -->

<?php
session_start();
    include "form_header.php";
?>
    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <!-- <div class="col-lg-5 d-none d-lg-block bg-register-image"></div> -->
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Login Now!</h1>
                            </div>
                            <div>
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
                            </div>
                            <form class="user" action="login_process.php" method="post">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-user" id="exampleInputEmail"
                                        placeholder="Email Address">
                                </div>
                                <div class="form-group">
                                        <input type="password" name="password" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Password">
                                    </div>
                                <button type="submit" href="login.html" class="btn btn-primary btn-user btn-block">
                                    Login
                                </button>
                                <hr>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="forgot-password.html">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="acc_create.php">Don't have an account? Register one!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
<?php
    include "form_footer.php";
?>
