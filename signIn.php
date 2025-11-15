<?php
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
        <title>VoteSLanka/sigin</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="signIn.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    </head>
    <body class="body"> 
        <div class="d1">
            <h1 style="color: #ffffff; margin-left: 800px; margin-top: 10px;">Register</h1>
            <div style="background-image: url(images/Registration.jpg); width: 750px; height: 500px; background-size: cover; background-repeat: no-repeat; margin-top: -58px;"></div>
        <div class="p" style="margin-left: 850px; margin-top: -450px; width: 400px; height: 400px;">
            <form action="checkregister.php" method="post">
            
            <h4 style="margin-top: 0%; margin-left: 15px; color: #ffffff;">Please register by entering the following details correctly !</h4><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="text" name="first_name" id="first_name" placeholder="First Name" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="text" name="last_name" id="last_name" placeholder="Last Name" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="text" name="nic" id="nic" placeholder="NIC" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="text" name="address" id="address" placeholder="Address" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="tel" name="contact" id="contact" placeholder="Contact Number" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
                    
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -15px; position: absolute;"></div>
            <h2 style="margin-top: -43px; margin-left: 15px; color: #ffffff;"><input type="email" name="email" id="email" placeholder="Email" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -10px; position: absolute;"></div>
            <h2 style="margin-top: -10%; margin-left: 15px; color: #ffffff;"><input type="password" name="password" id="pw1" placeholder="Password" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <!--submit button-->
            <input type="submit" name="submitButton" value="Sign In" class="input1"/>
            
            
        </form>
        </div>
            <?php
include './footeradmin.php';
?>   
        </div>
        
    </body>
</html>