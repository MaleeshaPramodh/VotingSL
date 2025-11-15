<?php
session_start();
require('./db_connection.php');

$party = '';
$vote = '';
$member_id = '';

if (isset($_SESSION['member_id'])) {
    $member_id = $_SESSION['member_id'];
}

if (isset($_POST['party'])) {
    $party = $_POST['party'];
}
if (isset($_GET['party'])) {
    $party = $_GET['party'];
}

if (isset($_POST['vote'])) {
    $vote = $_POST['vote'];
}

if (isset($_GET['vote'])) {
    $vote = $_GET['vote'];
}

//echo "this is party" . $party;
//echo "this is id" . $vote;
//echo "this is user id" . $member_id;

$selectquery = "SELECT voterid, partyid FROM tblvotes WHERE  voterid ='" . $member_id . "' AND partyid ='" . $party . "'";

$resultselect = $con->query($selectquery);

if ($resultselect->num_rows > 0) {

    while ($rowselect = $resultselect->fetch_assoc()) {
        header("Location:./vote.php?msg= You have already voted for this Position !");
    die();
    }
} else {

    $voteInsert = "INSERT INTO tblvotes (voterid, partyid, candidateid) VALUES ('" . $member_id . "', '" . $party . "', '" . $vote . "')";
    $resultinsert = $con->query($voteInsert);


    $voteUpdate = "UPDATE tbcandidates SET candidate_votes = candidate_votes+1 WHERE candidate_votes= '" . $vote . "' ";

    $resultUpdate = $con->query($voteUpdate);
    
    if ($voteInsert) {
                    echo "Voted Saved Successfully! to '" . $vote . "'";
                    header("Location:./vote.php?msg= Voted Saved Successfully!");
    die();
                } else {
                    echo 'Error!' . $con->error;
                }
}
    ?>