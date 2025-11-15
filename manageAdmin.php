<!DOCTYPE html>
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
        <title>VoteSLanka/Manage Administrator</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="manageAdmin.css"/>
    </head>
    <body style="background-image:url('images/202641-light-color-plain-background.jpg'); background-size: 100%; background-repeat: no-repeat;" class="b">
                    
         <div class="div1">
             <h2 style="margin-left: 42%;">REGISTER</h2>   
           
             <form  method="post" action="manageAdminAction.php">
            <p class="text"><input class="input1 input4" type="text" name="first_name" id="first_name" placeholder="First Name" /></p> 
            <p class="text"><input class="input1 input4" type="text" name="last_name" id="last_name" placeholder="Last Name" /></p>
            <p class="text"><input class="input1 input4" type="text" name="nic" id="nic" placeholder="NIC" /></p>
            <p class="text"><input class="input1 input4" type="text" name="address" id="address" placeholder="Address" /></p>
            <p class="text"><input class="input1 input4" type="text" name="contact" id="contact" placeholder="Contact" /></p>
            <p class="text"><input class="input1 input4" type="email" name="email" id="email" placeholder="Email" /></p>
            <p class="text"><input class="input1 input4" type="password" name="password" id="password" placeholder="Password" /></p> 
            <button class="button button1">Register</button> <br/> 
        </form> 
       <table class="c">
            <tr>
                <th >ID</th>
                <th >First Name</th>
                <th >Last Name</th>
                <th >NIC</th>
                <th >Address</th>
                <th >Contact</th>
                <th >Email</th>
                <th>Password</th>
            </tr>
            <?php
            $query = "SELECT member_id, first_name, last_name, nic, address, contact, email ,password FROM tbmembers WHERE user_type = 1";

            $result = $con->query($query);

            while ($row = $result->fetch_assoc()) {
                ?>
            <form action="manageAdminUpdate.php" method="post">
                    <tr>
                        <td class="d"><input  class="inputs4" type="text" name="member_id" id="member_id" value="<?php echo $row["member_id"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="first_name" id="first_name" value="<?php echo $row["first_name"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="last_name" id="last_name" value="<?php echo $row["last_name"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="nic" id="nic" value="<?php echo $row["nic"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="address" id="address" value="<?php echo $row["address"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="contact" id="contact" value="<?php echo $row["contact"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="email" name="email" id="email" value="<?php echo $row["email"]; ?>"/></td>
                        <td class="d"><input  class="inputs4" type="text" name="password" id="password" value="<?php echo $row["password"]; ?>"/></td> 
                        
                    <td > <input type="submit" class="button2" value="update" style="outline: none; height: 23px; margin-left: -5px;" ></button></td> 
            </form>
            <td >  <a href="manageAdminDelete.php?member_id=<?php echo $row["member_id"]; ?>"> 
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