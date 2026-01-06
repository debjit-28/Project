<?php
    include 'db_connect.php';
    session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $exis_password = $_SESSION['user']['password'];


    if(!password_verify($current_password, $exis_password)){
        header("Location: change_pass.php");
        $_SESSION['message'] = "Current password is incorrect.";
        $_SESSION['type'] = "danger";
        return;
    }
    $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
    $password_update_query = mysqli_query($conn, "UPDATE users SET password='$hashed_new_password' WHERE id='{$_SESSION['user']['id']}'");

    if($password_update_query){
        $_SESSION['message'] = "Password changed successfully.";
        $_SESSION['type'] = "success";
        header("Location: change_pass.php");
        return;
        // Update session password
        // $_SESSION['user']['password'] = $hashed_new_password;
    } else {
        $_SESSION['message'] = "Error updating password.";
        $_SESSION['type'] = "warning";
        header("Location: change_pass.php");
    }

    // // Fetch the current password from the database
    // $query = "SELECT password FROM users WHERE email='$email'";
    // $result = mysqli_query($conn, $query);
    // $row = mysqli_fetch_assoc($result);

    // if($row && password_verify($current_password, $row['password'])){
    //     // Update to the new password
    //     $update_query = "UPDATE users SET password='$hashed_new_password' WHERE email='$user_email'";
    //     if(mysqli_query($conn, $update_query)){
    //         echo "Password changed successfully.";
    //     } else {
    //         echo "Error updating password.";
    //     }
    // } else {
    //     echo "Current password is incorrect.";
    // }
}
?>