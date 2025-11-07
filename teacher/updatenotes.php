<?php
$con = mysqli_connect("localhost", "root", "", "sms");
$id = $_GET['id'];

if (isset($_POST['submit'])) {
    $class = $_POST['class'];
    $subject = $_POST['subject'];


    // File handling
    $folder = "uploads/";
    $image_file = $_FILES['file']['name'];
    $file = $_FILES['file']['tmp_name'];
    $target_file = $folder . basename($image_file);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is uploaded
    if ($file != '') {



        // Check file type


        // Update image file path in the database
        $query = "SELECT file FROM notes WHERE id='$id'";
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
        $query = "UPDATE notes SET file='$image_file' WHERE id='$id'";
        $sql = mysqli_query($con, $query);
        if (!$sql) {
            echo 'Failed to update image file path in the database';
            exit;
        }
    }

    // Update other user information
    $query = "UPDATE notes SET class='$class', subject='$subject' WHERE id='$id'";
    $sql = mysqli_query($con, $query);
    if (!isset($error)) {
        header("location:viewnotes.php");
    } else {
        echo 'Something went wrong';
    }
}

// Retrieve existing data
$res = mysqli_query($con, "SELECT * FROM notes WHERE id=$id");
$row = mysqli_fetch_array($res);
?>


















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Dashboard/studentdashboard.css">
    <script src="./updateregistration.js"></script>
    <link rel="stylesheet" href="./style.css" />

<style>
/* Style for form container */
.FORM {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  background-color: #f9f9f9;
  position: absolute;
    top: 40%;
    left: 60%;
    transform: translate(-50% , -50%);
}

/* Style for form header */
.head {
  text-align: center;
}

/* Style for form text inputs */
.text input[type="text"], .text input[type="file"] {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 4px;
}

/* Style for submit button */
.button-1 {
    background-color: rgb(102, 177, 204);
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

/* Hover effect for submit button */
.button-1:hover {
  background-color: #45a049;
}

/* Style for form container with image and text */
.imgtext {
  text-align: center;
}

/* Style for hidden input */
.form_con input[type="hidden"] {
  display: none;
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

                <!-- ======form ======= -->
                <form action="" method="post" name="FORM" class="FORM" enctype="multipart/form-data" onsubmit="return validform()">

                    <h1 class="head">Update Data</h1>

                    <div class="imgtext">
                        <!-- =======================username===================== -->
                        <div class="text">
                            <div class="form_con">
                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id" id="id"><br>
                            </div>

                            <div class="form_con">

                                <input type="text" name="class" id="class" class="textfield" value="<?php echo $row['class']; ?>" placeholder="Enter your class name " />

                            </div>
                            <!-- ===========================email============================== -->
                            <div class="form_con">
                                <input type="text" name="subject" id="subject" class="textfield" value="<?php echo $row['subject']; ?>" placeholder=" Enter your E-mail" />


                            </div>


                            <div class="form_con ">
                                <input type="file" id="file" name="file" value="./<?php echo $row['file']; ?>" accept="image/*">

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