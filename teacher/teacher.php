<?php
session_start();

if(isset($_POST['submit']))
{
$con = mysqli_connect('localhost', 'root', '', 'SMS');
$email=$_POST['email'];
$sql="select * from teacherinfo where email ='$email' ";
$query=mysqli_query($con,$sql);
$rst= mysqli_fetch_array($query);
if($rst)
    {
     $name=$_POST['name'];
     $_SESSION['name']=$name;
     $update="UPDATE teacherinfo SET name = '$name' WHERE email='$email'"; 
     $update1=mysqli_query($con,$update);
}}
?>





















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Dashboard/studentdashboard.css">

  <style>
    /* Reset default browser styles */


/* Style for the form container */
.login-page 
{
    position: absolute;
    top: 30%;
    left: 60%;
    transform: translate(-50% , -50%);
    width: 500px; /* Adjust as needed */
    margin: 50px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #f9f9f9;
}

/* Style for the form header */
.loginform {
    text-align: center;
    margin-bottom: 20px;
}

/* Style for the input boxes */
.inputbox {
    margin-bottom: 20px;
}

.inputtext {
    margin-bottom: 10px;
}

.inputtext label {
    display: block;
    font-weight: bold;
}

.inputfield {
    width: 100%; /* Full width */
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
}

/* Style for the submit button */
#submit {
    background-color: rgb(102, 177, 204);
    color: #fff;
    border: none;
    border-radius: 3px;
    padding: 10px 20px;
    cursor: pointer;
}



  </style>
</head>

<body>
    <div class="dashboard">
        <div class="topnav">
            <h3>Teacher dashboard</h3>
            <button class="btn"><a href="../Login and register/logout.php" class="logout-button">Log out</a>
            </button>
        </div>
        <div class="homepage">
            <div class="sidenav">
                <div class="myprofile">
                    <a href="./teacher.php">My Profile</a>

                </div>
                <div class="myprofile">
                    <a href="./notes.php">Notes</a>

                </div>
                <div class="myprofile">
                    <a href="./viewnotes.php"> Edit Notes</a>

                </div>

            </div>
            <div class="sidebody">
                <div class="login">
                    <form action="" method="post"  name="form" id="form">
                        <div class="login-page">
                            <h2 class="loginform">
                                Profile Settings</h2>
                            <div class="inputbox">
                                <div class="inputtext">
                                    <label> Name</label><br>
                                    <input type="text" id="name" class="inputfield" name="name" value="<?php echo $_SESSION['name'];
                                                                                                        ?>">
                                   
                                </div>
                                <div class="inputtext">
                                    <label>Email</label><br>
                                    <input type="text" id="email" readonly class="inputfield" name="email" value="<?php echo $_SESSION['email'];
                                                                                                        ?>">
                                </div>
                          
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

