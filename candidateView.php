<?php
include './db_connection.php';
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
        <title>VoteSLanka/Candidates</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="candidateView.css"/>
    </head>
    <body>
        <table style="margin-left: 30%;">
                <tr  style="color: white;">
                    <th >ID</th>
                <th >Candidates Name</th>
                <th >Candidates Parties</th>
                </tr>
                 <?php
                    $query = "SELECT candidate_id, candidate_name, party FROM tbcandidates";

                    $result = $con->query($query);

                    while ($row = $result->fetch_assoc()) {
                        ?>
                <form action="manageCandidatesUpdate.php" method="post">
                            <tr style="color: white">
                                <td class="d"><input  class="inputs4" type="text" name="candidate_id" id="candidate_id" value="<?php echo $row["candidate_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="candidate_name" id="candidate_name" value="<?php echo $row["candidate_name"]; ?>"/></td>
                        <td class="d"><input class="input1 input4" type="text" name="party" id="party" value="<?php echo $row["party"]; ?>"/></td>
  
                            </tr>
                        </form>
                        <?php
                    }
                    ?>
      </table>
        <?php
include './footeradmin.php';
?>
    </body>
</html>
