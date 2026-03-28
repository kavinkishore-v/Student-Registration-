<?php include "config.php"; ?>

<?php

    $id = $_GET['id'];

    $sql = "SELECT * FROM students1234 WHERE id='$id'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['update']))
    {

    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $course=$_POST['course'];

    $update = "UPDATE students1234 SET
    fullname='$name',
    email='$email',
    phone='$phone',
    course='$course'
    WHERE id='$id'";

    mysqli_query($conn,$update);

    header("Location:view.php");

    }

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Registration</title>

<style>

body {
font-family: Arial, sans-serif;
background: linear-gradient(to right,#4facfe,#68898a);
display:flex;
justify-content:center;
align-items:center;
height:95vh;
}

.form-container{
background-color:rgba(255,255,255,0.1);
padding:30px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
width:400px;
}

.form-group{
margin-bottom:15px;
}

input,select,textarea{
width:100%;
padding:5px;
border-radius:5px;
border:1px solid #ccc;
background-color:transparent;
}

button{
width:100%;
padding:10px;
background:rgb(35,113,35);
border:none;
color:white;
font-size:16px;
border-radius:5px;
}

</style>
</head>

<body>

<div class="form-container">

<h2>Edit Registration</h2>

<form method="POST">
<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" value="<?php echo $row['fullname']; ?>"><br><br>
</div>

<div class="form-group">
<label>Email</label>
<input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>
</div>

<div class="form-group">
<label>Course</label>
<input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>
</div>


    <button><input type="submit" name="update" value="Update"></button>
</form>

<br>
</div>

</body>
</html>