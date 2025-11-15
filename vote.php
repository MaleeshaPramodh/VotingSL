<?php
session_start();

require('./db_connection.php');

$is_login = "";
$member_id = "";

if (isset($_SESSION['is_login'])) {
    $is_login = $_SESSION['is_login'];
}
if ($is_login != true) {
    header("Location:./login.php?msg=Please Login Again !");
    die();
}

if (isset($_SESSION['member_id'])) {
    $id = $_SESSION['member_id'];
}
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
        <?php
                //loop through all table rows

                $searchParty = "SELECT * FROM tbpositions";
                $resultparty = $con->query($searchParty);

                if ($resultparty->num_rows > 0) {

                    while ($resRow = $resultparty->fetch_assoc()) {
                        ?>
        <table style="margin-left: 20%;">
            <tr>
                <th class="d" style="color: #00ffff;"><a><?php echo $resRow["party_id"]; ?></a></th>
                <th class="d" style="color: #ffffff;"><?php echo $resRow["party_name"]; ?></th>
                <th class="d"><img height='100' width='100' src="images/<?php echo $resRow["image"]; ?> "></th>
                <th class="d"><button align="center" class="atc"><a style='border: none; color: #000066; background-color: #00ff33; border-radius: 2px;' href="voteCandidates.php?party_id=<?php echo $resRow['party_id']; ?>">Select</a></button></th>
        </tr>
        </table>
                        <?php
                    }
                }
                ?>

    </body>
    <?php include'./footeradmin.php'; ?>
</html>
