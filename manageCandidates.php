<!DOCTYPE html>
<?php
include './db_connection.php';
include './headeradmin.php';

$positions_retrieved = mysqli_query($con, "SELECT * FROM tbpositions");
?>


<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>VoteSLanka/Manage Candidates</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="manageCandidates.css"/>
    </head>
    <body style="background-image:url('images/202641-light-color-plain-background.jpg'); background-size: 100%; background-repeat: no-repeat;" class="b">
                    
         <div class="div1">
             <h2 style="margin-left: 42%;">REGISTER</h2>   
           
             <form  method="post" action="manageCandidateAction.php">
            <p class="text"><input class="input1 input4" type="text" name="candidate_name" id="candidate_name" placeholder="Candidate Name" /></p> 
            <p class="text"><SELECT class="input1 inputs4" name="party" style="margin-left: 60px;">
                                <?php while ($row = mysqli_fetch_array($positions_retrieved)) { ?>
                                    <option value="<?php echo $row['party_id']; ?>"> <?php echo $row['party_name']; ?></option>
                                    <?php
                                }
                                ?>
                            </SELECT></p>
            
            <button class="button button1">Register</button> <br/> 
        </form> 
       <table class="c">
            <tr>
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
                    <tr>
                        <td class="d"><input  class="inputs4" type="text" name="candidate_id" id="candidate_id" value="<?php echo $row["candidate_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="candidate_name" id="candidate_name" value="<?php echo $row["candidate_name"]; ?>"/></td>
                        <td class="d"><input class="input1 input4" type="text" name="party" id="party" value="<?php echo $row["party"]; ?>"/></td>
  

                    <td > <input type="submit" class="button2" value="update" style="outline: none; height: 23px; margin-left: 0px;" ></button></td> 
            </form>
            <td >  <a href="manageCandidatesDelete.php?candidate_id=<?php echo $row["candidate_id"]; ?>"> 
                    <input type="button" class="button3" value="delete" style="outline: none; height: 23px; margin-left: 0px;"> 
                                </a></td>
                        </tr>
                   
                <?php
            }
            ?>
        </table>
            
                  </div>  
         </br>
      
         <div style="width: 100%; height: 35px; background-color: #333333; margin-top: 68px; margin-left: -10px;">
            <p class="copyright"> &COPY; 2021 VoteSLanka Voting System. @ All Rights Reserved</p>
        </div>

                    
          </body>
</html>