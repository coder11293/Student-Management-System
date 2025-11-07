<!-- For update -->
<?php
session_start();
if(isset($_POST['submit']))
{
$con = mysqli_connect('localhost', 'root', '', 'SMS');
$email=$_POST['email'];
$sql="select * from studentmaster where email ='$email' ";
$query=mysqli_query($con,$sql);
$rst= mysqli_fetch_array($query);
if($rst)
    {
     $name=$_POST['name'];
     $password=$_POST['password'];
     $_SESSION['name1']=$name;
     $_SESSION['password1']=$name;
     $update="UPDATE studentmaster SET name = '$name' , password ='$password' WHERE email='$email'"; 
     $update1=mysqli_query($con,$update);
}}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="studentdashboard.css">
    <link rel="stylesheet" href="myprofile.css">


</head>

<body>
    <div class="dashboard">
        <div class="topnav">
            <h3>Student dashboard</h3>
            <button class="btn"><a href="../Login and register/logout.php" class="logout-button">Log out</a>
            </button>
        </div>
        <div class="homepage">
            <div class="sidenav">
                <div class="myprofile">
                    <a href="./myprofile.php">My Profile</a>

                </div>
                <div class="myprofile">
                    <a href="./teacher.php">Teacher</a>

                </div>
                <div class="myprofile">
          <a href="./teacherpdf1.php">notes</a>

        </div>

                <div class="myprofile">
                    <a href="./Course.php">Course</a>

                </div>

            </div>
            <div class="sidebody">
                <div class="login">
                    <form action="" method="post" onsubmit="return validateform()" name="form" id="form">
                        <div class="login-page">
                            <h2 class="loginform">
                                Profile Settings</h2>
                            <div class="inputbox">
                                <div class="inputtext">
                                    <label> Name</label><br>
                                    <input type="text" id="name" class="inputfield" name="name" value="<?php echo $_SESSION['name1'];
                                                                                                        ?>">
                                    <p class="error" id="name_error"></p>
                                </div>
                                <div class="inputtext">
                                    <label>Email</label><br>
                                    <input type="text" id="email" readonly class="inputfield" name="email" value="<?php echo $_SESSION['email1'];
                                                                                                        ?>">
                                    <p class="error" id="email_error"></p>
                                </div>
                                <div class="inputtext">
                                    <label>Password</label><br>
                                    <input type="password" id="password" class="inputfield" name="password" value="<?php echo $_SESSION['password1'];
                                                                                                        ?>">
                                    <p class="error" id="password_error"></p>
                                </div>

                                <div class="inputtext">

                                    <input type="submit" value="Update" id="submit" class="inputfield" name="submit">
                                </div>

                            </div>
                        </div>
                    </form>
                </div>


            </div>


        </div>

    </div>
</body>

</html>