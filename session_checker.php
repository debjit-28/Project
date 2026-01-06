<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: acc_login.php");
    return;
}
?>