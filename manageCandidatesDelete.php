<?php
//include_once './Error_handling1.php';
include './db_connection.php';

$candidate_id= $_GET["candidate_id"];


$sql = "DELETE FROM tbcandidates WHERE candidate_id= '".$candidate_id."' ";

$isDelete = mysqli_query($con, $sql);

if($isDelete){
    echo  "Product Deleted Successfully!";
}else{
    echo 'Error!' . $con->error;
}
header("Location:./manageCandidates.php");
            die();
?>
