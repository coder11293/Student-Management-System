<?php
session_start();
if (isset($_POST['submit'])) {
    $conn = mysqli_connect("localhost", 'root', "", 'SMS');
    $email = $_POST['email'];
    $password = $_POST['password'];
    $q = "select * from adminmaster where email = '$email' && password = '$password'";
    $rst = mysqli_query($conn, $q);
    $pnt = mysqli_num_rows($rst);
    if ($pnt > 0) {
        header('Location:../Dashboard/Registerstudent.php');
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
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="../Dashboard/myprofile.html">
</head>

<body>
    <div class="login">
        <form action="#" method="post">
            <div class="login-page">
                <h2 class="loginform">
                    Admin Login Form</h2>
                <?php
                if (isset($error)) {
                    foreach ($error as $error) {
                        echo
                        '<p class="incorrect">'
                            . $error .
                            '</p>';
                    }
                }
                ?>


                <div class="inputbox">
                    <div class="inputtext">
                        <label>Email</label><br>
                        <input type="email" id="email" class="inputfield" name="email">
                    </div>
                    <div class="inputtext">
                        <label>Password</label><br>
                        <input type="password" id="password" class="inputfield" name="password">
                    </div>
                    <div class="inputtext">

                        <input type="submit" value="login" id="btn" class="inputfield" name="submit">
                    </div>

                </div>
            </div>
        </form>
    </div>

</body>

</html>