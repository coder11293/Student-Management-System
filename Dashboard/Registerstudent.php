<?php
$con = mysqli_connect('localhost', 'root', '', 'SMS');
$sql = "select * from studentmaster";
$query = mysqli_query($con, $sql);
?>



















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="studentdashboard.css">
    <link rel="stylesheet" href="addstudent.css">
    <style>
        .viewstudent td,
        th {
            width: 200px;
            height: 40px;
            text-align: center;

        }

        h4 {
            font-size: 35px;
            height: 15vh;
            position: relative;
            top: 50px;
            text-align: center;

        }

        .header {
            height: 50vh;
            width: 80%;
            margin: auto;
        }
    </style>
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
                <div class="header">
                    <h4>View registration form</h4>

                    <form action="./deleteregister.php" method="post"></form>
                    <table border="2px" class="viewstudent" cellspacing="0" cellspadding="0">
                        <tr>
                            <th>
                                id
                            </th>
                            <th>
                                Name

                            </th>
                            <th>
                                Email
                            </th>


                            <th>
                                Password
                            </th>
                            <th>
                                action
                            </th>
                        </tr>
                        <tr>
                            <?php
                                            $con = mysqli_connect('localhost', 'root', '', 'sms');
                                            $sql = "select * from studentmaster";
                                            $query = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($query)) 
                            
                            
                            
                            {

                            ?>
                                <td>
                                    <?php echo $row['userid'];
                                    ?>
                                </td>
                                <td>
                                    <?php echo $row['name'];
                                    ?>
                                </td>
                                <td>
                                    <?php echo $row['email'];
                                    ?>
                                </td>
                                <td>
                                    <?php echo $row['password'];
                                    ?>
                                </td>
                                <td>
                                    <a href='deleteregister.php?userid=<?php echo $row["userid"]; ?>'>Delete</a>
                                </td>


                        </tr>
                    <?php


                            }
                    ?>

                    </table>
                    </form>
                </div>
            </div>
</body>

</html>