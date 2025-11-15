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
        <title>VoteSLanka/Parties</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="candidateView.css"/>
    </head>
    <body style="background-size: 100%;">
        <table style="margin-left: 25%; position: relative;">
                <tr  style="color: white;">
                <th >Party ID</th>
                <th >Party Name</th>
                <th >Abbreviation Name</th>
                <th >Logo</th>
                </tr>
                 <?php
                    $query = "SELECT party_id, party_name, abbreviation, image FROM tbpositions";

                    $result = $con->query($query);

                    while ($row = $result->fetch_assoc()) {
                        ?>
                <form action="partyUpdate.php" method="post">
                            <tr style="color: white">
                        <td class="d"><input  class="inputs4" type="text" name="party_id" id="party_id" value="<?php echo $row["party_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="party_name" id="party_name" value="<?php echo $row["party_name"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="abbreviation" id="abbreviation" value="<?php echo $row["abbreviation"]; ?>"/></td>
                        
                        <td class="inputs2" style="text-align: left;">
                            <img height='60' width='70' src="images/<?php echo $row["image"]; ?> ">
                            
                        </td>
                            </tr>
                        </form>
                        <?php
                    }
                    ?>
      </table>
        
    </body>
</html>
<?php
include './footeradmin.php';
?>