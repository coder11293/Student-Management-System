<?php
session_start();
$con=mysqli_connect('localhost','root','','SMS');
$name=$_POST["name"];
$email=$_POST["email"];
$password=$_POST["password"];
$q="select * from studentmaster where email ='$email'";
$sql=mysqli_query($con,$q);
$pnt=mysqli_num_rows($sql);
if($pnt>0)
{
    echo 'email is already exist';
    
}
else
{
    $query="insert into studentmaster(name,email,password) VALUES ('$name','$email','$password')";

 
}
if (mysqli_query($con,$query))
{
          header("location:login1.php");
}

?>