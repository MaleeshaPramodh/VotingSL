<link rel="shortcut icon" href="Images/ebdb6c1064154d168c7978410fd4f122_Djt_icon.ico">
<?php
$con=mysqli_connect('localhost', 'root', '','voteslanka') or die(mysqli_error());
if($con->connect_error){
    echo 'Error !, Not Connected.' . $con->connect_error;
}else{
 //  echo "connected Successfully !";
}
?>
