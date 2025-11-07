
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
    <div class="dashboard">
        <div class="topnav">
            <h3>Student dashboard</h3>
            <button class="btn"><a href="../Login and register/logout.php" class="logout-button">Log out</a>
            </button>
        </div>
        <div class="homepage">
            <div class="sidenav">
                <div class="myprofile">
                    <a href="myprofile.php">My Profile</a>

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
              
            <div class="header">
          <h4>View Teacher</h4>

          <div class="container my-4">


            <table class="table" border="2px" class="viewstudent" cellspacing="0" cellspadding="0" >
              <thead>

                <tr>
                
                  <th>NAME</th>
                  <th>EMAIL</th>
                  <th>PHONE</th>
                  <th>DESCRIPTION</th>
                  <th>IMAGE</th>
                  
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
         
          <td>$row[name]</td>
          <td>$row[email]</td>
          <td>$row[number]</td>
          <td>$row[description]</td>
          
          <td><img src='$row[file]' width='50px' alt=''></td>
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

