<?php
// Create connection
$con = mysqli_connect("localhost", "root", "", "stbdm12");

// Check connection
if (!$con) {
    die("Database connection error: " . mysqli_connect_error());
}

// Get form data
$e  = $_POST['name'];
$nam   = $_POST['email'];
$m   = $_POST['mobile'];
$p = $_POST['course'];
$s = $_POST['action'];

// Insert query
$sql = "INSERT INTO student (name, email, mobile, course,
action)
        VALUES ('$e', '$nam', '$m', '$p', '$s')";

// Execute query
if (mysqli_query($con, $sql)) {
    echo "1 Record Added";
} else {
    echo "Record Insertion Error: " . mysqli_error($con);
}

// Close connection
mysqli_close($con);
?>