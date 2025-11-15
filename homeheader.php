<!DOCTYPE html>
<?php
if(session_id() == ''){
    session_start();
}
$is_login = FALSE;

if(isset($_SESSION['is_login'])){
    $is_login = $_SESSION['is_login'];
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
        <link type="text/css" rel="stylesheet" href="homeheader.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    </head>
    <body class="body">
        <div aling='center'>
        <?php
    if (isset($_GET['msg'])) {
        ?>    
        <p style="color: red; margin-top: -5px; margin-left: 65%; margin-top: 280px; position: absolute;"><?php echo $_GET['msg']; ?></p>
    </div>

    <?php
}
?>
        
        <div class="div">
            <table>
            <tr>
                <td class="col1">
                    
                    <a href="index.php"><div class="div-logo"></div></a>
                </td>
                
                <td style="width: 10%;">
                    
                </td>
                
                <td class="col2">
                    <a class="galery" href="index.php">
                        <span class="s1">Home</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                    <a class="schedule" href="partiesView.php">
                    <span class="s1">Election Parties</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                    <a class="whatwedo" href="candidateView.php">
                    <span class="s1">Candidates</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                    <a class="whatwedo" href="vote.php">
                    <span class="s1">Vote</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                </td>
                <td class="col3">
                    <a class="whatwedo" href="mproduct.php">
                    <span class="s1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                    
                    <?php
        if($is_login){
            ?> 
            <a class="whatwedo" href="profile.php"><span class="s1">Profile</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>
            <a class="whatwedo" href="logout.php"><span class="s1">Logout</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>
        <?php 
        }else{
            ?>
        <a class="whatwedo" href="login.php"><span class="s1">Login</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>  
        <a class="whatwedo" href="signIn.php"><span class="s1">Register</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>
        <?php  
        }
        ?>

                </td>
            </tr>
        </table>
            </div> 
    </body>
</html>
