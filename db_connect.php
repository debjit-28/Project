<?php
$host="localhost";
$username="root";
$password="";
$db_name="techtitan";


$conn=mysqli_connect($host,$username,$password,$db_name);

if(!$conn){
    echo "DB not connected!!";
}


?>