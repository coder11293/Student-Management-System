<?php
$con = mysqli_connect("localhost", "root", "", "sms");
$id = $_GET['id'];

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $number = $_POST['number'];
  $description = $_POST['description'];

  // File handling
  $folder = "upload/";
  $image_file = $_FILES['file']['name'];
  $file = $_FILES['file']['tmp_name'];
  $target_file = $folder . basename($image_file);
  $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

  // Check if file is uploaded
  if ($file != '')
   {
    // Check file size
    if ($_FILES["file"]["size"] > 2097152) {
      echo 'Your image is too large. Upload less than 2MB in size.';
      exit(); // Stop execution if file size is too large
    }

    // Check file type
    $allowed_extensions = array("jpg", "jpeg", "png");
    if (!in_array($imageFileType, $allowed_extensions)) {
      echo 'Only JPG, JPEG, PNG files are allowed';
      exit(); // Stop execution if file type is not allowed
    }

    // Update image file path in the database
    $query = "SELECT file FROM teacherinfo WHERE id='$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $old_file = $row['file'];

    // Delete old image file from the server
    if (file_exists($old_file)) {
      unlink($old_file);
    }

    // Move uploaded file to the target folder
    move_uploaded_file($file, $target_file);

    // Update the database with the new image file path
    $query = "UPDATE teacherinfo SET file='$target_file' WHERE id='$id'";
    $sql = mysqli_query($con, $query);
    if (!$sql)
     {
        echo 'Failed to update image file path in the database';
        exit;
    }
  }

  // Update other user information
  $query = "UPDATE teacherinfo SET name='$name', email='$email', number='$number', description='$description' WHERE id='$id'";
  $sql = mysqli_query($con, $query);
  if (!isset($error)) {
    header("location:viewteacher.php");
  } else {
    echo 'Something went wrong';
  }
}

// Retrieve existing data
$res = mysqli_query($con, "SELECT * FROM teacherinfo WHERE id=$id");
$row = mysqli_fetch_array($res);
?>


















<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./studentdashboard.css">
  <script src="./updateregistration.js"></script>
  <link rel="stylesheet" href="./style.css" />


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

        <!-- ======form ======= -->
        <form action="" method="post" name="FORM" class="FORM" enctype="multipart/form-data" onsubmit="return validform()">

          <h1 class="head">Update Teacher</h1>

          <div class="imgtext">
            <!-- =======================username===================== -->
            <div class="text">
              <div class="form_con">
                <input type="hidden" value="<?php echo $row['id']; ?>" name="id" id="id"><br>
              </div>

              <div class="form_con">

                <input type="text" name="name" id="name" class="textfield" value="<?php echo $row['name']; ?>" placeholder="Enter your teacher name " />
                <p class="error" id="name_error"></p>
              </div>
              <!-- ===========================email============================== -->
              <div class="form_con">
                <input type="email" name="email" id="email" class="textfield" value="<?php echo $row['email']; ?>" placeholder=" Enter your E-mail" />
                <p class="error" id="email_error"></p>

              </div>
              <!-- ===========================phone number============================== -->
              <div class="form_con">
                <input type="text" maxlength="10" name="number" id="number" value="<?php echo $row['number']; ?>" class="textfield" placeholder="Enter your Phone number " />
                <p class="error" id="pnumber_error"></p>
              </div>
              <div class="form_con">
                <input type="text" name="description" id="description" class="textfield" value="<?php echo $row['description']; ?>" placeholder="Enter your teacher description " />

                <p class="error" id="pnumber_error"></p>
              </div>

              <div class="form_con ">
                <input type="file" id="file" name="file" value="<?php echo $row['file']; ?>" accept="image/*">

                <input type="submit" name="submit" id="submit" class="button-1" value="Update" placeholder="" />

              </div>
            </div>
            <!-- ===========================image upload=========================== -->
            <!-- <div class="img">
            

    <div class="container">
        <div class="img-area" data-img="">
        <img src='' width='50px' alt=''>
        </div>
        <p class="select-image">Select Image</p>

    </div>



</div> -->


          </div>
      </div>
    </div>
</body>


</html>