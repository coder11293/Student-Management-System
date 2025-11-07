<?php
$con = mysqli_connect('localhost', 'root', '', 'SMS');
$id = $_GET['id']; 
$sql = "DELETE FROM studentinfo WHERE id='$id'";
if (mysqli_query($con, $sql))
{
    header("location:ViewStudent.php");
}
?>
