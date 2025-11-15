<?php
session_start();
include './db_connection.php';

$is_login = "";
$member_id = "";

if (isset($_SESSION['is_login'])) {
    $is_login = $_SESSION['is_login'];
}
if (isset($_SESSION['member_id'])) {
    $member_id = $_SESSION['member_id'];
}

if ($is_login != true) {
    header("Location:./login.php?msg=Please Login Again !");
    die();
}

$first_name = "";
$last_name = "";
$nic = "";
$address = "";
$contact = "";
$email = "";
$password = "";


if (isset($_POST['first_name'])) {
    $first_name = $_POST['first_name'];
}

if (isset($_POST['last_name'])) {
    $last_name = $_POST['last_name'];
}

if (isset($_POST['nic'])) {
    $nic = $_POST['nic'];
}
if (isset($_POST['$address'])) {
    $address = $_POST['$address'];
}

if (isset($_POST['contact'])) {
    $contact = $_POST['contact'];
}
if (isset($_POST['email'])) {
    $email = $_POST['email'];
}

if (isset($_POST['password'])) {
    $password = $_POST['password'];
}

if ($first_name == '') {
    header("Location:../profile.php?msg=Name not Found!");
    die();
}
if ($nic == '') {
    header("Location:./profile.php?msg= NIC not Found !");
    die();
}
if ($contact == '') {
    header("Location:./profile.php?msg= Contact not Found!");
    die();
}
if ($password == '') {
    header("Location:./profile.php?msg=password not Found!");
    die();
}


$updateprofile = "UPDATE `voter` SET `first_name`='" . $first_name . "', `last_name`= '" . $last_name . "',`nic`='" . $nic . "', address`='" . $address . "',`contact`= '" . $contact . "', `email`='" . $email . "',`password`='" . $password . "', `isactive`= '1',`user_type`= '2' WHERE member_id = '" . $member_id . "' ";

$result = $con->query($updateprofile);

if ($result === TRUE) {
    echo "Profile Updated Successfully!";
} else {
    header("Location:./profile.php?msg=Update Failed!");
}
?>