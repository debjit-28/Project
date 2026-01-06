<?php
include 'db_connect.php';
session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fname = mysqli_real_escape_string($conn, $_POST['change_fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['change_lname']);
}
    $profile_update_query = mysqli_query($conn, "UPDATE users SET fname='$fname', lname='$lname' WHERE id='{$_SESSION['user']['id']}'");

    if($profile_update_query){
        $_SESSION['message'] = "Profile changed successfully.";
        $_SESSION['type'] = "success";
        // Update session profile info
        $_SESSION['user']['fname'] = $fname;
        $_SESSION['user']['lname'] = $lname;
        header("Location: change_profile.php");
        return;
    } else {
        $_SESSION['message'] = "Error updating profile.";
        $_SESSION['type'] = "warning";
        header("Location: change_profile.php");
    } 
?>