<?php
// Database connection
$servername = "localhost"; // Assuming your database is hosted locally
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "sms";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $class = $_POST["class"];
    $subject = $_POST["subject"];

    // File upload handling
    $targetDir = "uploads/";
    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    // Check if file is selected
    if (!empty($fileName))
     {
        // Allow certain file formats
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf');
        if (in_array($fileType, $allowTypes)) {
            // Upload file to server
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
                // Insert file details into database
                $sql = "INSERT INTO notes (class, file,subject) VALUES ('$class', '$fileName','$subject')";
                if ($conn->query($sql) === TRUE) 
                {
                    echo "File uploaded successfully.";
                } else {
                    echo "Error: " ;
                }
            } 
            else 
            {
                echo "Error uploading your file.";
            }
        } else
         {
            echo "Invalid file format.";
        }
    } else 
    {
        echo "Please select a file.";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Dashboard/studentdashboard.css">
    <!-- <link rel="stylesheet" href="../Dashboard/myprofile.css"> -->
    <style>
        .login-page {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            position: absolute;
    top: 50%;
    left: 60%;
    transform: translate(-50% , -50%);
        }

        .loginform {
            margin-top: 0;
        }

        .inputbox {
            margin-bottom: 20px;
        }

        .inputtext label {
            display: block;
            margin-bottom: 5px;
        }

        .inputtext input[type="text"],
        .inputtext input[type="file"],
        .inputtext select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            
            border-radius: 5px;
            box-sizing: border-box;
        }

        .inputtext input[type="submit"] {
        
    background-color: rgb(102, 177, 204);
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
        label{
            position: relative;
            top: 15px;
            font-size: 20px;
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
                    <a href="./teacher.php">Notes</a>

                </div>
                <div class="myprofile">
                    <a href="./viewnotes.php">Edit Notes</a>

                </div>

            </div>
            <div class="sidebody">
                <div class="login">
                    <form action="" method="post" enctype="multipart/form-data" name="form" id="form">
                        <div class="login-page">
                            <h2 class="loginform">
                                Add notes</h2>
                            <div class="inputbox">
                                <div class="inputtext">
                                    <label> class</label><br>
                                    <select name="class" id="class">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                    </select>

                                </div>
                                <div class="inputtext">
                                    <label>subject</label><br>
                                    <input type="text" id="subject" class="inputfield" name="subject">
                                </div>

                                <div class="inputtext">
                                    <label>file</label><br>
                                    <input type="file" id="file" class="inputfield" name="file">
                                </div>

                            </div>

                            <div class="inputtext">

                                <input type="submit" value="ADD NOTES" id="submit" class="inputfield" name="submit">
                            </div>

                        </div>
                </div>
                </form>
            </div>


        </div>


    </div>

    </div>
</body>

</html>