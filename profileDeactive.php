<?php
session_start();
include './db_connection.php';

$is_login = "";
$member_id = "";

if (isset($_SESSION['is_login'])) {
    $is_login = $_SESSION['is_login'];
}
if (isset($_SESSION['member_id'])) {
    $member_id= $_SESSION['member_id'];
}

if ($is_login != true) {
    header("Location:./login.php?msg=Please Login Again !");
    die();
}

$query = "UPDATE tbmembers SET isactive = '0' WHERE member_id = '".$member_id."'";

$result = $con->query($query);

if($result===TRUE){
   header("Location:logout.php?msg=User Deactivated Successfully !");
   
}else{
    header("Location:./profile.php?msg=Account Deactivation Fail !"); 
}
?>