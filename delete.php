<?php
include "config.php";

$id = $_GET['id'];

$sql = "DELETE FROM students1234 WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location:view.php");

?>