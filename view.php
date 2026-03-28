<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Student Records Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body style="background-color: lightblue;">

<h1>Student Records Dashboard</h1>

<table border="2">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>Course</th>
<th>Address</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php

$sql="SELECT * FROM students1234";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

$id=$row['id'];

echo "<tr>

<td>".$row['id']."</td>
<td>".$row['fullname']."</td>
<td>".$row['email']."</td>
<td>".$row['phone']."</td>
<td>".$row['gender']."</td>
<td>".$row['course']."</td>
<td>".$row['address']."</td>

<td><a href='edit.php?id=$id'><button style = 'background-color:green;'>Edit</button></a></td>

<td><a href='delete.php?id=$id'><button style = 'background-color:red;'>Delete</button></a></td>

</tr>";

}

?>

</table>

<br>

<a href="register.php">Add New Student</a>

</body>
</html>