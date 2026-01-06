<?php
session_start();
$_SESSION['message']= null;
$_SESSION['type']= null;
include("db_connect.php");
if($_SERVER['REQUEST_METHOD']=="POST"){


    $fname= mysqli_real_escape_string($conn,$_POST['fname']);
    $lname= mysqli_real_escape_string($conn,$_POST['lname']);
    $email= mysqli_real_escape_string($conn,$_POST['email']);
    $password= mysqli_real_escape_string($conn,$_POST['password']);
    $cpassword= mysqli_real_escape_string($conn,$_POST['cpassword']);


    $email_check_query= mysqli_query($conn,"SELECT * FROM `users` WHERE `Email`='$email'");

    if(mysqli_num_rows($email_check_query) > 0){
        $_SESSION['message']= "This Email already exists ,try with another email.";
        $_SESSION['type']= "danger";
        header("location:acc_create.php");
        return;
    }

    if($password != $cpassword){
        $_SESSION['message']= "Password and Confirm Password do not match.";
        $_SESSION['type']= "danger";
        header("location:acc_create.php");
        return;
    }

    $hashed_password= password_hash($password, PASSWORD_DEFAULT);


    $user_insert_query=mysqli_query($conn,"INSERT INTO `users`( `fname`, `lname`, `email`, `password`) 
    VALUES ('$fname', '$lname', '$email', '$hashed_password')");

    // $validate_query= mysqli_query($conn,$user_insert_query);

    if (!$user_insert_query) {
        $_SESSION['message']= "Registration failed. Please try again.";
        $_SESSION['type']= "danger";
        header("location:acc_create.php");
        return;
    }
    $_SESSION['message']= "New user with {$email}, registered successfully.";
    $_SESSION['type']= "success";
    header("location:acc_create.php");
     return;
} 

?>