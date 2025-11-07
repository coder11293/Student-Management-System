<?php
 $conn = mysqli_connect("localhost", 'root', "", 'SMS');
 session_start();
 session_unset();
 session_destroy();
 header("location:../Homepage/index.html");
 ?>
