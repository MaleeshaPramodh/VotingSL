<?php

//Image upload end
//include_once './Error_handling1.php';

include './db_connection.php'; 


$party_name = $_POST['party_name'];
$abbreviation = $_POST['abbreviation'];
$image = $_POST['image'];



//echo $first_name."', '".$last_name."', '".$nic."', '".$email."', '".$password;
$sql = "INSERT INTO tbpositions(`party_name`, `abbreviation`, `image`) VALUES ('".$party_name."', '".$abbreviation."', '".$image."')";
$isSaved = mysqli_query($con, $sql);

//if($isSaved){
//    echo  "User Saved Successfully!";
//}else{
 //   echo 'Error!'.$con->error;
//}

//mysqli_close($con);
header("Location:./party.php");
            die();
?>