<?php
$conn = mysqli_connect('localhost', 'root', '', 'sms');


if (isset($_POST["update"]))
 {
    $id = $_POST["id"];
    $courseName = $_POST["course_name"];
    $className = $_POST["class_name"];

   
    $sql = "UPDATE courses SET course_name='$courseName', class_name='$className' WHERE id='$id'";
    $squery = mysqli_query($conn, $sql);


    if ($squery) {
        header("location:viewcourse.php");
    }
    } 
        


// Fetch the course record based on ID for editing
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // Retrieve course  from the database
    $sql = "SELECT * FROM courses WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>


































<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Courses by Class</title>
    <link rel="stylesheet" href="studentdashboard.css">
    <link rel="stylesheet" href="addstudent.css">
</head>
<style>
    .container {
        max-width: 600px;
        margin: 50px auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }

    label {
        font-size: 16px;
        margin-bottom: 8px;
        display: block;
    }

    input[type="text"] {
        width: 100%;
        font-size: 16px;

    }

    input[type="text"],
    input[type="submit"] {
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    input[type="submit"] {
        background-color: rgb(102, 177, 204);


        border: none;
        cursor: pointer;

    }
</style>

<body>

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
                        <a href="./Registerstudent.php">View Registration</a>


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
                    <div class="container">


                        <h2>Update Course</h2>
                        <form method="POST">
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                Class Name: <input type="text" name="class_name" value="<?php echo $row['class_name']; ?>"><br>
                                Course Name: <input type="text" name="course_name" value="<?php echo $row['course_name']; ?>"><br>

                                <input type="submit" name="update" value="Update Data">
                            </form>




                    </div>
                </div>
            </div>
        </div>
    </body>

</html>