<?php
$conn = mysqli_connect('localhost', 'root', '', 'sms');
if (isset($_GET['id'])) {
    $courseId =$_GET['id'];
    $sql = "DELETE FROM courses WHERE id = '$courseId'";
    if (mysqli_query($conn, $sql)) {

        header("location:viewcourse.php");
    }
} 
?>
