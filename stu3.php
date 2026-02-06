<?php
// Database connection
$con = mysqli_connect("localhost", "root", "", "stbdm12");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch data
$sql = "SELECT * FROM student";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
	<title>Student Details</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<h2>Student Details</h2>

<table border="1" >
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Course</th>
    <th>Actions</th>
    <th>Delete</th>
</tr>

<?php
$con = mysqli_connect("localhost","root","","student management");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($con, "DELETE FROM student WHERE id=$id");
}

header("Location: view1.php");
exit;
?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['actions']; ?></td>
    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete ?')">
           Delete
        </a>
    </td>
</tr>
<?php

	
?>
</table>

</body>
</html>

<?php
mysqli_close($con);
?>