<?php
if (session_id() == '') {
    session_start();
}
include './db_connection.php';

$is_login = "";
$member_id = "";


if (isset($_SESSION['is_login'])) {
    $is_login = $_SESSION['is_login'];
}
if (isset($_SESSION['member_id'])) {
    $member_id = $_SESSION['member_id'];
}

if (isset($_SESSION['first_name'])) {
    $first_name = $_SESSION['first_name'];
}


if ($is_login != true) {
    header("Location:./login.php?msg=Please Login Again !");
    die();
}

$getProfileData = "SELECT * FROM tbmembers WHERE member_id = '" . $member_id . "' ";

$result = $con->query($getProfileData);

$first_name = "";
$last_name = "";
$nic = "";
$address = "";
$contact = "";
$email = "";
$password = "";




if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        $member_id = $row['member_id'];
        $first_name = $row['first_name'];
        $last_name = $row['last_name'];
        $nic = $row['nic'];
        $address = $row['address'];
        $contact = $row['contact'];
        $email = $row['email'];
        $password = $row['password'];
    }
}
?>
<html>
    <head>
        <meta charset="UTF-8">  
        <title></title>
        <link type="text/css" rel="stylesheet" href="css/profile.css"/> 
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Calligraffitti&display=swap" rel="stylesheet">
    </head>
    <body>
        <?php
        include './homeheader.php';
        ?>

        <div class="prof_tbl" align="center">
            <div style="background-color: #ffffff;">
            <table class="profiletbl">
                <form action="profileUpdate.php" method="post" >

                    <tr>
                        <td colspan="2" align="center" class="bgcolumn"><h2 class="divtitle">Update Profile Details</h2></td>
                    </tr>
                    <tr>
                        <td class="namelabels" style="color:white;">x</td>
                    </tr>
                    <tr>
                        <td>ID Number:</td>
                        <td><?php echo $member_id; ?></td>
                    </tr>

                    <tr>
                        <td align="left" style="width: 50%"><label>First Name:</label></td>
                        <td><input class="profileinput" type="text" name="first_name" value="<?php echo $first_name; ?>" /></td>
                    </tr>
                    <br><br>
                    <tr>
                        <td>Last Name:</td>
                        <td><input class="profileinput" type="text" name="last_name" value="<?php echo $last_name; ?>" /></td>
                    </tr>
                    
                        
                    <tr>
                        <td>NIC:</td>
                        <td><input class="profileinput" type="text" name="nic" value="<?php echo $nic; ?>"  /></td>
                    </tr>
                    <tr>
                        <td>Address:</td>
                        <td><input class="profileinput" type="text" name="address" value="<?php echo $address; ?>"/></td>
                    </tr>
                    <tr>
                        <td>Contac:</td>
                        <td><input class="profileinput" type="text" name="contact" value="<?php echo $contact; ?>" /></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><input class="profileinput" type="text" name="email" value="<?php echo $email; ?>" /></td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td><input class="profileinput" type="password" name="password" value="<?php echo $password; ?>" /></td>
                    </tr>
                    <tr>
                        <td class="namelabels" style="color:white;">x</td>
                    </tr>
                    <tr>

                        <td colspan="2" align="center"><button style="background-color: #00ff33;" type="submit" >Update</button></td>
                        <td></td>
                    </tr>
                </form>
                <tr>
                    <td colspan="2" align="center"><a href="profileDeactive.php?member_id=<?php echo $member_id; ?>"><button style="background-color: #ff0000; color: #ffffff;">Delete</button></a></td>
                    <td></td>
                </tr>

            </table>
                </div>
        </div>
            <?php include'./footeradmin.php'; ?>
    </body>
</html>