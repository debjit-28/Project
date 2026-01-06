<?php
session_start();
include 'db_connect.php';
// include 'config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $address = $_POST['address'];

    $photo = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_folder = "uploads/".time().$photo;
    $uid=$_SESSION['user']['id'];


    if(move_uploaded_file($photo_tmp, $photo_folder)){
        $insert_query= mysqli_query($conn, "INSERT INTO `profile`(`user_id`, `photo`, `address`) 
        VALUES ('$uid','$photo_folder','$address')");

        if($insert_query){
            $_SESSION['message'] = "Profile Created Successfully";
            $_SESSION['type'] = "success";
            header("Location: change_profile.php");
            return;
        } else {
            $_SESSION['message'] = "Profile Creation Failed";
            $_SESSION['type'] = "error";
            header("Location: change_profile.php");
            return;
        }

    $sql = "UPDATE users SET photo='$photo_folder', address='$address' WHERE id='$uid'";
    $result = mysqli_query($conn, $sql);

    if($result){
        $_SESSION['message'] = "Profile Updated Successfully";
        $_SESSION['type'] = "success";
        header("Location: change_profile.php");
        exit();
    } else {
        $_SESSION['message'] = "Profile Update Failed";
        $_SESSION['type'] = "danger";
        header("Location: change_profile.php");
        exit();
    }
}
}
?>