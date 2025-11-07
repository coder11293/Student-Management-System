<?php
$con = mysqli_connect('localhost', 'root', '', 'sms');
$name12=$_POST['name'];
$gname12=$_POST['g_name'];
$email12=$_POST['email'];
$pnumber12=$_POST['p_number'];
$add1=$_POST['address'];
$dob12=$_POST['dob'];
$class12=$_POST['class'];
$gender=$_POST['gender'];
$query="insert into studentinfo (name,g_name,email,p_number,address,dob,class,gender) VALUES ('$name12','$gname12','$email12','$pnumber12','$add1','$dob12','$class12','$gender')";
if (mysqli_query($con, $query))
{
    header("location:addsudent.html");
}
?>
