<?php
include 'db_connect.php';


function get_profile($conn, $user_id) {
    $query = mysqli_query($conn, "SELECT * FROM `profile` WHERE user_id='$user_id'");
    if (!mysqli_num_rows($query) > 0) {
        return 0;
    }
    $user=mysqli_fetch_assoc($query);
    return $user;
}
?>