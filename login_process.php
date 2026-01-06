<?php
session_start();
include "db_connect.php";
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $email= mysqli_real_escape_string($conn,$_POST['email']);
    $password= mysqli_real_escape_string($conn,$_POST['password']);


    $email_check_query= mysqli_query($conn,"SELECT * FROM `users` WHERE `email`='$email'");

    if(mysqli_num_rows($email_check_query) == 0){
        $_SESSION['message']= "No user found with this email {$email},try again with a valid email.";
        $_SESSION['type']= "danger";
        header("location:acc_login.php");
        return;
    }

    $user= mysqli_fetch_assoc($email_check_query);
    if(!password_verify($password,$user['password'])){
        $_SESSION['message']= "Incorrect password, please try again.";
        $_SESSION['type']= "danger";
        header("location:acc_login.php");
        return;
    }
    $_SESSION['user']= $user;
    header("location:index.php");
    return;
}

?>