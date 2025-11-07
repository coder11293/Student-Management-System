<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../teacher/viewnotes.css">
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

    td {
      text-align: center;
    }
    /* ---------------form---------------- */
    /* Style the form container */
form {
    margin: 20px;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #f9f9f9;
}

/* Style the label */
form label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
}

/* Style the input fields */
form input[type="text"] {
    width: 200px;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 3px;
    box-sizing: border-box; /* Ensures padding and border are included in width */
}

/* Style the submit button */
form input[type="submit"] {
    padding: 8px 20px;
    border: none;
    border-radius: 3px;
    background-color: rgb(102, 177, 204);

    color: #fff;
    cursor: pointer;
}

/* Change button color on hover */
form input[type="submit"]:hover {
    background-color: #0056b3;
}

  </style>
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
        <div class="header">
          <h4>View Notes</h4>

          <div class="container my-4">
            <form action="" method="post" name="searchForm">
              <label>Search by Class:</label>
              <input type="text" name="searchClass">
              <input type="submit" value="Search">
          



            <table class="table" border="2px" class="viewstudent" cellspacing="0" cellspadding="0">
              <thead>

                <tr>
                  <th>ID</th>
                  <th>Class</th>
                  <th>subject</th>

                  <th>Download</th>
                </tr>
              </thead>
              <tbody>
                </form>

                <?php
                // Database connection
                $conn = mysqli_connect("localhost", "root", "", "sms");

                // Check if the search form is submitted
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["searchClass"])) {
                  // Sanitize the input
                  $searchClass = mysqli_real_escape_string($conn, $_POST["searchClass"]);

                  // Query to select notes based on class code
                  $query = "SELECT * FROM notes WHERE class = '$searchClass'";
                } else {
                  // Default query to select all notes
                  $query = "SELECT * FROM notes";
                }

                // Execute the query
                $data = mysqli_query($conn, $query);

                // Check if there are results
                if ($data) {
                  // Loop through the results
                  while ($row = mysqli_fetch_assoc($data)) {
                    echo "
        <tr>
          <th>$row[id]</th>
          <td>$row[class]</td>
          <td>$row[subject]</td>
          <td>
              <a class='btn btn-success' href='../Dashboard/teacherpdf.php?id=$row[id]'>Download</a>
          </td>
        </tr>";
                  }
                } else {
                  echo "No notes found for class: $searchClass";
                }

                // Close the database connection
                mysqli_close($conn);
                ?>





              </tbody>
            </table>
          </div>

        </div>
      </div>
</body>

</html>