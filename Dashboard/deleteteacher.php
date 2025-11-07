<?php 
 $con= mysqli_connect("localhost","root","","sms");
$id=$_GET['id']; 
$res=mysqli_query($con,"SELECT* from teacherinfo WHERE id=$id");
if($row=mysqli_fetch_array($res)) 
{
$deleteimage=$row['file']; 
}
$folder="upload/";
unlink($folder.$deleteimage);
$result=mysqli_query($con,"DELETE from teacherinfo WHERE id=$id") ; 
if($result)
{
	 header("location:viewteacher.php");
}
?> 