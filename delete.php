<?php
$con = mysqli_connect("localhost", "root", "", "stbdm12");

if (!$con) {
    die("Connection failed");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($con, "DELETE FROM student WHERE id=$id");
}

header("Location: view1.php");
exit();