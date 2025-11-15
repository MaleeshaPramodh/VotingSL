<?php
//include_once './Error_handling1.php';
include './db_connection.php'; //import statement 

$member_id = $_POST['member_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$nic = $_POST['nic'];
$address = $_POST['address'];
$contact = $_POST['contact'];
$email = $_POST['email'];
$password = $_POST['password'];


$sql = "UPDATE tbmembers SET member_id ='" . $member_id . "', first_name ='" . $first_name . "', last_name ='" . $last_name . "', nic ='" . $nic . "', address ='" . $address . "', contact ='" . $contact . "', email ='" . $email . "', password ='" . $password . "' WHERE member_id ='" . $member_id . "'";
$isSaved = mysqli_query($con, $sql);

if ($isSaved) {
    echo "User Updated Successfully!";
} else {
    echo 'Error!'.$con->error; //Error Handling (You can easily identify errors)
}

mysqli_close($con);
header("Location:./manageAdmin.php");
            die();
?>

