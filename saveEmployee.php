<?php
include 'conn.php';

$name = $_REQUEST['name'];
$department = $_REQUEST['department'];
$target = 0;

$savedata = "insert into employee_department (name,department,target) values ('$name', '$department', '$target');";
$result = mysqli_query($conn,$savedata);
?>