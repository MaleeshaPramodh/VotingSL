<?php
//include_once './Error_handling1.php';
include './db_connection.php'; //import statement 

$party_id = $_POST['party_id'];
$party_name = $_POST['party_name'];
$abbreviation = $_POST['abbreviation'];
$image = $_POST['image'];



$sql = "UPDATE tbpositions SET party_id ='" . $party_id . "', party_name ='" . $party_name . "',  image ='" . $image . "' WHERE party_id ='" . $party_id . "'";
$isSaved = mysqli_query($con, $sql);

if ($isSaved) {
    echo "Party Updated Successfully!";
} else {
    echo 'Error!'.$con->error; //Error Handling (You can easily identify errors)
}

mysqli_close($con);
header("Location:./party.php");
            die();
?>
