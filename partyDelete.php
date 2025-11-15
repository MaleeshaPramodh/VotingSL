<?php
//include_once './Error_handling1.php';
include './db_connection.php';

$party_id= $_GET["party_id"];


$sql = "DELETE FROM tbpositions WHERE party_id= '".$party_id."' ";

$isDelete = mysqli_query($con, $sql);

if($isDelete){
    echo  "Product Deleted Successfully!";
}else{
    echo 'Error!' . $con->error;
}
header("Location:./party.php");
            die();
?>
