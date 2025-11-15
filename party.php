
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
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>VoteSLanka/Manage Parties</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="party.css"/>
    </head>
    <body style="background-image:url('images/202641-light-color-plain-background.jpg'); background-size: 100%; background-repeat: no-repeat;" class="b">
                    
         <div class="div1">
             <h2 style="margin-left: 42%;">REGISTER</h2>   
           
             <form  method="post" action="PartyAction.php">
            <p class="text">Party : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class="input1 input4" type="text" name="party_name" id="party_name" placeholder="Party Name" /></p>
            <p class="text">Abbreviation :<input class="input1 input4" type="text" name="abbreviation" id="abbreviation" placeholder="Abbreviation Name" /></p>
            <p class="text">Logo : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input  class="input1 input4 box" type="file" name="image" id="image" placeholder="Logo" /></p> 
            <button class="button button1">Register</button> <br/> 
        </form> 
       <table class="c">
            <tr>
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
                    <tr>
                        <td class="d"><input  class="inputs4" type="text" name="party_id" id="party_id" value="<?php echo $row["party_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="party_name" id="party_name" value="<?php echo $row["party_name"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="abbreviation" id="abbreviation" value="<?php echo $row["abbreviation"]; ?>"/></td>
                        
                        <td class="inputs2" style="text-align: left;">
                            <img height='60' width='70' src="images/<?php echo $row["image"]; ?> ">
                            <input  class="inputs4" type="file" name="image" id="image" value="<?php echo $row["image"]; ?>"/>
                        </td>
                        
                    <td > <input type="submit" class="button2" value="update" style="outline: none; height: 23px; margin-left: -5px;" ></button></td> 
            </form>
            <td >  <a href="partyDelete.php?party_id=<?php echo $row["party_id"]; ?>"> 
                    <input type="button" class="button3" value="delete" style="outline: none; height: 23px; margin-left: -4.8px;"> 
                                </a></td>
                        </tr>
                   
                <?php
            }
            ?>
        </table>
            
                  </div>  
         </br>
      
         <div style="width: 100%; height: 35px; background-color: #333333; margin-top: 10%; margin-left: -10px;">
            <p class="copyright"> &COPY; 2021 VoteSLanka Voting System. @ All Rights Reserved</p>
        </div>

                    
          </body>
</html>