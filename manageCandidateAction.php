<?php

//include_once './Error_handling1.php';

include './db_connection.php'; 

			
$candidate_name = $_POST['candidate_name'];
$party = $_POST['party'];



//echo $first_name."', '".$last_name."', '".$nic."', '".$email."', '".$password;
$sql = "INSERT INTO tbcandidates(`candidate_name`, `party`) VALUES ('".$candidate_name."','".$party."')";
$isSaved = mysqli_query($con, $sql);

//if($isSaved){
//    echo  "User Saved Successfully!";
//}else{
 //   echo 'Error!'.$con->error;
//}

//mysqli_close($con);
header("Location:./manageCandidates.php");
            die();
?>