<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="studentdashboard.css">
    <link rel="stylesheet" href="addstudent.css">
    <style>
       
        .viewstudent td, th{
            width: 200px;
            height: 40px;
            text-align: center;
            
        }
        h4{
            font-size: 35px;
            height: 15vh;
            position: relative;
            top: 50px;
            text-align: center;
            text-transform: capitalize;
            
        }
        .header{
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
                  
                    <a href="./ViewStudent.html">Edit Student</a>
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
                <h4>Edit student</h4>


                <table border="2px" class="viewstudent" cellspacing="0" cellspadding="0" >
                <tr>
                    <th>
                        id
                    </th>
                    <th>
                    Name

                    </th>
                    <th>
                     Guardian Name
                    </th>

                    <th>
                        Email
                       </th>
                       <th>
                        Phone no
                       </th>
                       <th>
                        Address
                       </th>
                       <th>
                        DOB
                       </th>
                       <th>
                        Class
                       </th>
                       <th>
                        Gender
                       </th>
                       <th>
                        Action
                       </th>
                      
                </tr>

                    <?php
                    $con = mysqli_connect('localhost', 'root', '', 'sms');
$sql = "select * from studentinfo";
$query = mysqli_query($con, $sql);
$total = mysqli_num_rows($query);
                        while($row= mysqli_fetch_assoc($query))
                        {
                         
                         ?>
                          <td>
                          <?php echo $row['id'];
                                ?>
                          </td>
                            <td>
                                <?php echo $row['name'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['g_name'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['email'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['p_number'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['address'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['dob'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['class'];
                                ?>
                            </td>
                            <td>
                            <?php echo $row['gender'];
                                ?>
                            </td>
                            <td>
                    <a  href='updatestudent.php?id=<?php echo $row["id"];?>'>Edit</a>
                    <a  href='deletestudent.php?id=<?php echo $row["id"];?>'>Delete</a>
                  </td>
                        </tr>
                        <?php

                         
                        }

                        ?>

            </table>
        </div>
            </div>
</body>
</html>