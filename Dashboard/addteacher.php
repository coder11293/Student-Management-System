<?php
$con = mysqli_connect("localhost", "root", "", "sms");




$name = $_POST['name'];
$email = $_POST['email'];
$number = $_POST['number'];
$description = $_POST['description'];

// Check if email already exists
$query_check_email = "SELECT COUNT(*) as count FROM teacherinfo WHERE email = '$email'";
$result_check_email = mysqli_query($con, $query_check_email);
$row = mysqli_fetch_assoc($result_check_email);
if ($row['count'] > 0) {
    echo 'Sorry, this email address is already registered.';
    exit();
}

$folder = "upload/";
$image_file = $_FILES['file']['name'];
$file = $_FILES['file']['tmp_name'];
$path = $folder . $image_file;
$target_file = $folder . basename($image_file);
$imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);

// Check file type
if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
    echo  'Sorry, only JPG, JPEG, PNG files are allowed';
    exit();
}

// Check file size
if ($_FILES["file"]["size"] > 2097152) {
    echo 'Sorry, your image is too large. Upload less than 2 MB in size.';
    exit();
}

// Move uploaded file
if (!move_uploaded_file($file, $target_file)) {
    echo 'Sorry, there was an error uploading your file.';
    exit();
}

// Insert record into database
$query = "INSERT INTO teacherinfo (name, email, number, description, file) VALUES ('$name', '$email', '$number', '$description', '$target_file')";
$result = mysqli_query($con, $query);

if ($result) {
    header("location:addteacher.html");
} else {
    echo 'Error: ' . mysqli_error($con);
}

mysqli_close($con);
?>
