<?php include "config.php"; ?>

<?php

    if($_SERVER["REQUEST_METHOD"]=="POST"){

    $id=$_POST['id'];
    $name=$_POST['fn'];
    $email=$_POST['em'];
    $password=$_POST['pw'];
    $phone=$_POST['pn'];
    $gender=$_POST['gender'];
    $course=$_POST['course'];
    $address=$_POST['address'];

    $sql="INSERT INTO students1234(id,fullname,email,password,phone,gender,course,address)
    VALUES('$id','$name','$email','$password','$phone','$gender','$course','$address')";

    $conn->query($sql);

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

<h2>Student Registration</h2>

<form method="POST">

<div class="form-group">
<label>Student ID</label>
<input type="text" name="id" required>
</div>

<div class="form-group">
<label>Full Name</label>
<input type="text" name="fn" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="em">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="pw">
</div>

<div class="form-group">
<label>Phone</label>
<input type="tel" name="pn">
</div>

<div class="form-group">
<label>Gender</label>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
</div>

<div class="form-group">
<label>Course</label>
<select name="course">
<option>BCA</option>
<option>CS</option>
<option>BBA</option>
<option>B.Tech</option>
</select>
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address"></textarea>
</div>

<button type="submit">Register</button>

</form>

<br>

<a href="view.php">
<button>Go to Dashboard</button>
</a>

</div>

</body>
</html>