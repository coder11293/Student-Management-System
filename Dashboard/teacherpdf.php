<?php
// Database connection
$servername = "localhost"; // Assuming your database is hosted locally
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "sms";

$conn = new mysqli($servername, $username, $password, $dbname);


// Serve file download
if (isset($_GET['id'])) {
    $fileId = $_GET['id'];
    
    // Fetch file details from database
    $sql = "SELECT * FROM notes WHERE id=$fileId";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $filePath = "../teacher/uploads/" . $row['file'];
        // Check if file exists
        if (file_exists($filePath)) 
        {
            // Serve file for download
            header("Content-Disposition: attachment; filename=" . $row['file']);
            readfile($filePath);
            exit;
        } else {
            echo "File not found.";
        }
    } else {
        echo "Invalid file ID.";
    }
}


?>
