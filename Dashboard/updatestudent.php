<?php
$con = mysqli_connect('localhost', 'root', '', 'sms');
$id = $_GET['id'];
$sql = "SELECT * FROM studentinfo WHERE id='$id'";

$query = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($query);
if (isset($_POST['update'])) {
    $name12 = $_POST['name'];
    $gname12 = $_POST['g_name'];
    $email12 = $_POST['email'];
    $pnumber12 = $_POST['p_number'];
    $add1 = $_POST['address'];
    $dob12 = $_POST['dob'];
    $class12 = $_POST['class'];
    $query1 = "UPDATE studentinfo SET name='$name12', g_name='$gname12', email='$email12', p_number='$pnumber12', address='$add1', dob='$dob12', class='$class12'  WHERE id='$id'";
   $result = mysqli_query($con, $query1);

    if ($result) {
        header("location:ViewStudent.php");
    }
}

?>












<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="studentdashboard.css">
    <link rel="stylesheet" href="addstudent.css">
    <script src="./addstudent.js"></script>

</head>

<body>
    <div class="dashboard">
        <div class="topnav">
            <h3>Admin dashboard</h3>
            <button class="btn"><a href="../Login and register/logout.php" class="logout-button">Log out</a>
            </button>
        </div>
        <div class="homepage">
            <div class="sidenav">
                <div class="myprofile">
                    <a href="./Registerstudent.php">View Registration </a>

                </div>

                <div class="myprofile">
                    <a href="./addsudent.html">Add Student</a>

                </div>
                <div class="myprofile">

                    <a href="./ViewStudent.php">Edit Student</a>
                </div>


                <div class="myprofile">
                    <a href="./addteacher.html">Add Teacher</a>

                </div>
                <div class="myprofile">
                    <a href="./viewteacher.php">Edit Teacher</a>

                </div>
                <div class="myprofile">
                    <a href="./addcourse.html">Add course</a>

                </div>
                <div class="myprofile">
                    <a href="./viewcourse.php">Edit course</a>

                </div>

            </div>
            <div class="sidebody">
                <form action="" method="post" name="FORM" class="FORM" enctype="multipart/form-data" onsubmit="return validform()">
                    <h2 class="heading">Update Student</h2>
                    <div class="form_container">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <div class="first_field">
                            <label>Full Name</label><br>
                            <input type="text" name="name" id="name" value="<?php echo $row['name']; ?>" class="input_text" placeholder="Enter your Name">
                            <p class="error" id="name_error"></p>
                        </div>
                        <div class="first_field">
                            <label for="">Guardian Name</label><br>
                            <input type="text" id="g_name" name="g_name" value="<?php echo $row['g_name']; ?>" class="input_text" placeholder="Enter your guardian name">
                            <p class="error" id="gname_error"></p>
                        </div>
                    </div>
                    <div class="form_container">
                        <div class="first_field">
                            <label>Email</label><br>
                            <input type="text" id="email" name="email" value="<?php echo $row['email']; ?>" class="input_text" placeholder="Enter your Email ">
                            <p class="error" id="email_error"></p>
                        </div>
                        <div class="first_field">
                            <label for="">Phone Number</label><br>
                            <input type="text" id="p_number" name="p_number" value="<?php echo $row['p_number']; ?>" class="input_text" placeholder="Enter your number">
                            <p class="error" id="pnumber_error"></p>
                        </div>
                    </div>
                    <div class="form_container">
                        <div class="first_field">
                            <label>Address</label><br>
                            <input type="text" id="address" name="address" value="<?php echo $row['address']; ?>" class="input_text" placeholder="Enter your Address">
                            <p class="error" id="add1_error"></p>
                        </div>
                        <div class="first_field">
                            <label for="">Date of Birth</label><br>
                            <input type="date" id="dob" name="dob" value="<?php echo $row['dob']; ?>" class="input_text">
                            <p class="error" id="dob_error"></p>
                        </div>
                    </div>

                    <div class="form_container">
                        <div class="first_field">
                            <label>Class</label><br>
                            <input type="text" id="class" name="class" value="<?php echo $row['class']; ?>" class="input_text" placeholder="Enter your class">
                            <p class="error" id="class_error"></p>
                        </div>

                        <div class="first_field">
                            <label>Gender</label>
                            <br>
                            <br>
                            <input type="radio" name="gender" id="gender" value="Male" checked>
                            <label>Male</label>

                            <input type="radio" name="gender" id="gender" value="Female">
                            <label>Female</label>


                        </div>
                    </div>
                    <div class="form_container">
                        <div class="first_field">

                            <input type="submit" name="update" id="update" class="btn" value="Update Student">
                        </div>




                    </div>
                </form>


            </div>

        </div>
    </div>
</body>

</html>