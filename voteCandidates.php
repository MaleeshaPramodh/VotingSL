<?php
session_start();
require('./db_connection.php');

$party_id = '';

if (isset($_SESSION['member_id'])) {
    $id = $_SESSION['member_id'];
}
if (isset($_POST['party_id'])) {
    $party_id = $_POST['party_id'];
}

if (isset($_GET['party_id'])) {
    $party_id = $_GET['party_id'];
}


$query = "SELECT * FROM tbcandidates WHERE party = '" . $party_id . "' ";

$result = $con->query($query);
//echo "this is the id:" . $party_id;
include './homeheader.php';
?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>VoteSLanka/Vote</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="candidateView.css"/>
    </head>
    <body>
        <form method="post" action="voteAction.php">
            <div align='center'>
                <div class="grid-container" align='center'> 

                    <?php
                    if ($result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {
                            ?>
                    <table style="margin-top: 20px;">
                        <tr><th class="d"><input type='text' name='vote' value='<?php echo $row['candidate_id']; ?>'/></th>
                            <th class="d" style="color: #ffff00;"><?php echo $row['candidate_name'] ?></th>
                            <th class="d"> <a><input style="background-color: #00cc00; color: #000000;" class="atc" type='submit' /></a></th>
                            <a><input type='hidden' name='party' value='<?php echo $row['party']; ?>' /></a></tr>
                    </table>
                            <?php
                        }
                    }
                    ?>

                    </form>

    </body>
    
</html>
<?php include'./footeradmin.php'; ?>