<?php
session_start();
if (isset($_POST['submit'])) {
    $con = mysqli_connect('localhost', 'root', '', 'sms');
    $email = $_POST['email'];
    $name = $_POST['name'];
    $q = "select * from teacherinfo where  email = '$email'  && name = '$name' ";
    $query = mysqli_query($con, $q);
    if (mysqli_num_rows($query) >0) {
        // Teacher exists, set session variables and redirect
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $name;
        header("Location:../teacher/teacher.php");
        exit();
    } else {
        $error[] = 'incorrect email or password';
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login1.css">
    <link rel="stylesheet" href="../Dashboard/myprofile.html">
</head>

<body>
    <div class="login">
        <form action="" method="post">
            <div class="login-page">
                <h2 class="loginform">
                    Teacher Login Form</h2>



                <?php
                if (isset($error))
                 {
                    foreach ($error as $error) 
                    {
                        echo '<p class="incorrect">'
                            . $error .
                            '</p>';
                    }
                }
                ?>


                <div class="inputbox">
                <div class="inputtext">
                    
                    <input type="text" id="name" class="inputfield" name="name" placeholder="Name">
                </div>
                    <div class="inputtext">
                    
                        <input type="email" id="email" class="inputfield" name="email" placeholder="Email">
                    </div>
                    
                    <div class="inputtext">

                        <input type="submit" value="Log In" id="btn" class="inputfield" name="submit">
                    </div>
                  
                </div>
            </div>
        </form>
    </div>

</body>

</html>