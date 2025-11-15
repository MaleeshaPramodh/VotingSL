<?php
include './db_connection.php';
include './headeradmin.php';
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
        <title>VoteSLanka/Parties</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="candidateView.css"/>
    </head>
    <body style="background-image:url('images/202641-light-color-plain-background.jpg'); background-size: 100%; background-repeat: no-repeat;" class="b">
        <table style="margin-left: 25%; margin-top: 20px; position: relative;">
            <tr  style="color: #009900;">
                <th >ID</th>
                <th >Candidates Name</th>
                <th >Candidates Parties</th>
                <th >Votes Results</th>
                </tr>
                 <?php
                    $query = "SELECT candidate_id, candidate_name, party, candidate_votes FROM tbcandidates";

                    $result = $con->query($query);

                    while ($row = $result->fetch_assoc()) {
                        ?>
                <form action="manageCandidatesUpdate.php" method="post">
                            <tr style="color: white">
                       <td class="d"><input  class="inputs4" type="text" name="candidate_id" id="candidate_id" value="<?php echo $row["candidate_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="candidate_name" id="candidate_name" value="<?php echo $row["candidate_name"]; ?>"/></td>
                        <td class="d"><input class="input1 input4" type="text" name="party" id="party" value="<?php echo $row["party"]; ?>"/></td>
                        <td class="d"><input class="input1 input4" type="text" name="candidate_votes" id="candidate_votes" value="<?php echo $row["candidate_votes"]; ?>"/></td>

                            </tr>
                        </form>
                        <?php
                    }
                    ?>
      </table>
        
        
    </body>
    <div style="width: 100%; height: 35px; background-color: #333333; margin-top: 40%; margin-left: -10px;">
            <p class="copyright"> &COPY; 2021 VoteSLanka Voting System. @ All Rights Reserved</p>
        </div>
</html>
