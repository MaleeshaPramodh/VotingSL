<?php
//include_once './Error_handling1.php';
include './db_connection.php';

$member_id= $_GET["member_id"];


$sql = "DELETE FROM tbmembers WHERE member_id= '".$member_id."' ";

$isDelete = mysqli_query($con, $sql);

if($isDelete){
    echo  "Product Deleted Successfully!";
}else{
    echo 'Error!' . $con->error;
}
header("Location:./manageAdmin.php");
            die();
?>
