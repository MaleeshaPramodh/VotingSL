<?php

session_start();
include './db_connection.php';


$nic = "";
$password = "";


if (isset($_POST['nic'])) {
    $nic = $_POST['nic'];
}
if (isset($_POST['password'])) {
    $password = $_POST['password'];
}


if ($nic == '') {
    header("Location:./login.php?msg=NIC Required!");
    die();
}
if ($password == '') {
    header("Location:./login.php?msg=Password !");
    die();
}

$query = "SELECT * FROM tbmembers WHERE nic = '".$nic."' ";

$result = $con->query($query);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $pass = $row['password'];
        $isactive = $row['isactive'];
        $user_type = $row['user_type'];

        if ($password == $pass and $user_type == 1 and $isactive == 1) {
            header("Location:./admin.php");
            
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['nic'] = $row['nic'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['isactive'] = $row['isactive'];
            $_SESSION['is_login'] = TRUE;
            
        } else if ($password == $pass and $user_type == 2 and $isactive == 1) {
            //login related actions
            //update session with paramas
            $_SESSION['member_id'] = $row['member_id'];
            $_SESSION['nic'] = $row['nic'];
            $_SESSION['first_name'] = $row['first_name'];
            //$_SESSION['votestatus'] = $row['votestatus'];
            $_SESSION['isactive'] = $row['isactive'];
            $_SESSION['is_login'] = TRUE;

            header("Location:./index.php");
            die();
        }else {
            header("Location:./login.php?msg=Incorrect Password !");
            die();
        }
    }
} else {
    header("Location:./login.php?msg=Invalid User !");
    die();
}
?>