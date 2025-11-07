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
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }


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
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
    }

    button[type="submit"] {
        padding: 10px 20px;
        font-size: 16px;
        background-color: rgb(102, 177, 204);
        border: none;
        border-radius: 5px;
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

                        <h2>Edit Course</h2>
                        <form method="post" action="">
                            <label for="class_name">Enter Class Name:</label><br>
                            <input type="text" id="class_name" name="class_name"><br><br>
                            <button type="submit">View Courses</button>
                        </form>
                        <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {

                            $conn = mysqli_connect('localhost', 'root', '', 'sms');




                            $className =  $_POST["class_name"];


                            $sql = "SELECT * FROM courses WHERE class_name = '$className'";

                            // Execute query
                            $result = mysqli_query($conn, $sql);


                            if (mysqli_num_rows($result)) 
                            {
                                
                                echo "<h3>Courses for class: $className</h3>";
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "Course Name: " . $row["course_name"] . " ";
                                  
                                    echo "<a href='updatecourse.php?id=" . $row["id"] .  "'>Update</a>" . " ";
                                    echo "<a href='deletecourse.php?id=" . $row["id"] . "'>Delete</a><br>";
                                }
                            } else {
                                echo "No courses found for the class";
                            }
                        }
                        ?>




                    </div>
                </div>
            </div>
        </div>
    </body>

</html>