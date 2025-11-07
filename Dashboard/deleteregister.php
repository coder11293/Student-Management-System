<?php
$con = mysqli_connect('localhost', 'root', '', 'sms');
$userid = $_GET['userid']; 
$sql = "DELETE FROM studentmaster WHERE userid='$userid'";
if (mysqli_query($con, $sql))
{
    header("location:Registerstudent.php");
}
?>
