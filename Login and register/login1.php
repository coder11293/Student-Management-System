 <?php
session_start();
if (isset($_POST['submit'])) {
    $con = mysqli_connect("localhost", 'root', "", 'SMS');
    $email = $_POST['email'];
    $password = $_POST['password'];
    $q = "select * from studentmaster where email = '$email' && password = '$password'";
    $query = mysqli_query($con, $q);
    $r = mysqli_num_rows($query);
    if ($r==1) {
        $row=mysqli_fetch_array($query);
        $_SESSION['name1']=$row['name'];
        $_SESSION['email1']=$row['email'];
        $_SESSION['password1']=$row['password'];
        header('Location:../Dashboard/myprofile.php');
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
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="../Dashboard/myprofile.html">
</head>

<body>
    <div class="login">
        <form action="#" method="post">
            <div class="login-page">
                <h2 class="loginform">
                    Login to your account</h2>



                <?php
                if (isset($error)) {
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
                    
                        <input type="email" id="email" class="inputfield" name="email" placeholder="Email">
                    </div>
                    <div class="inputtext">
                        
                        <input type="password" id="password" class="inputfield" name="password" placeholder="Password">
                    </div>
                    <div class="inputtext">

                        <input type="submit" value="Log In" id="btn" class="inputfield" name="submit">
                    </div>
                    <div class="inputtext">
                        <p class="inputfield1">
                            Don't have an account? <a href="./register.html">Register here.</a>
                        </p>

                    </div>
                </div>
            </div>
        </form>
    </div>

</body>

</html>