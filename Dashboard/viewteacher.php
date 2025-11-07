<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./studentdashboard.css">
  <style>
    .btn1 {

      background: transparent;
      padding: 11px;
      width: 170px !important;
      outline: none;
      font-size: 20px;
      margin-top: 15px;
      border: 2px solid blueviolet;
      text-align: center;
    }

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
      text-transform: capitalize;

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
          <h4>Edit Teacher</h4>

          <div class="container my-4">


            <table class="table" border="2px" class="viewstudent" cellspacing="0" cellspadding="0">
              <thead>

                <tr>
                  <th>ID</th>
                  <th>NAME</th>
                  <th>EMAIL</th>
                  <th>PHONE</th>
                  <th>DESCRIPTION</th>
                  <th>IMAGE</th>
                  <th>ACTIONS</th>
                </tr>
              </thead>
              <tbody>
                <?php


                $conn = mysqli_connect("localhost", "root", "", "sms");

                $query = "SELECT * FROM teacherinfo";

                $data = mysqli_query($conn, $query);

                $total = mysqli_num_rows($data);




                while ($row = mysqli_fetch_assoc($data)) {


                  echo "
        <tr>
          <th>$row[id]</th>
          <td>$row[name]</td>
          <td>$row[email]</td>
          <td>$row[number]</td>
          <td>$row[description]</td>
          
          <td><img src='$row[file]' width='50px' alt=''></td>
          </td>
          <td>
                    <a class='btn btn-success' href='updateteacher.php?id=$row[id]'>Edit</a>
                    <a class='btn btn-danger' href='deleteteacher.php?id=$row[id]'>Delete</a>
                  </td>
        </tr>
        ";
                }
                ?>




              </tbody>
            </table>
          </div>

        </div>
      </div>
</body>

</html>