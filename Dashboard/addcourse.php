<?php
    $conn = mysqli_connect('localhost', 'root', '', 'sms');
    $courseName = $_POST["course_name"];
    $className = $_POST["class_name"];
    $sql = "INSERT INTO courses (course_name, class_name) VALUES ('$courseName', '$className')";
    if(mysqli_query($conn,$sql))
    {
     header("location:addcourse.html");
    }
    ?>