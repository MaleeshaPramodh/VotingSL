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
        <title>VoteSLanka/login</title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="logoIn.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    </head>
    <body class="body"> 
        <div class="d1">
            <h1 style="color: #ffffff; margin-left: 800px; margin-top: 10px;">Log In</h1>
            <div style="background-image: url(images/Hand-tying-laptop-computer-with-password-login-on-screen.jpg); width: 800px; height: 500px; background-size: contain; background-repeat: no-repeat; margin-top: -58px;"></div>
        <div class="o" style="margin-left: 850px; margin-top: -450px; width: 400px; height: 400px;">
            <form action="checklogin.php" method="post">
            
            <h4 style="margin-top: 0%; margin-left: 15px; color: #ffffff;">If you're Registerd user, please login using your  Email & Password to vote for the elections. If not, Please register from the below section.</h4><br/><br/>
            
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: 30px; position: absolute;"></div>
            <h2 style="margin-top: 0%; margin-left: 15px; color: #ffffff;"><input type="text" name="nic" placeholder="NIC" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            <div style="width: 300px; height: 1px; background-color: #ffffff; margin-left: 35px; margin-top: -10px; position: absolute;"></div>
            <h2 style="margin-top: -10%; margin-left: 15px; color: #ffffff;"><input type="password" name="password" placeholder="Password" style="margin-left: 20px; width: 300px; height: 20px; border: none; background: none; color: #ffffff; outline: none;" /></h2><br/><br/>
            
            <!--submit button-->
            <input type="submit" name="submitButton" value="Login" class="in"/>
            </form>
            <h5 style="color: #ffffff; margin-left: 70px; margin-top: 20px;">Don't You have Account?</h5>
            <a href="signIn.php"><input type="button" name="Button" value="Register" class="l" style="width: 70px; height: 20px; margin-left: 235px; margin-top: -40px; background: none; border: none; color: #ffff00; position: absolute;"/></a>
        
        </div>
            <?php
include './footeradmin.php';
?>  
        </div>
      
    </body>  
</html>

