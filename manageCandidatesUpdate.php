<?php
//include_once './Error_handling1.php';
include './db_connection.php'; //import statement 

$candidate_id = $_POST['candidate_id'];
$candidate_name = $_POST['candidate_name'];
$party = $_POST['party'];

$sql = "UPDATE tbcandidates SET candidate_id ='" . $candidate_id . "', candidate_name ='" . $candidate_name . "', party ='" . $party . "' WHERE candidate_id ='" . $candidate_id . "'";
$isSaved = mysqli_query($con, $sql);

if ($isSaved) {
    echo "User Updated Successfully!";
} else {
    echo 'Error!'.$con->error; //Error Handling (You can easily identify errors)
}

mysqli_close($con);
header("Location:./manageCandidates.php");
            die();
?>
