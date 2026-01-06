<?php
session_start();
session_destroy();
header("Location: acc_login.php");
return;
?>