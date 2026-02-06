<?php
require"registerdbcon.php";

$name =$_POST['name'];
$description =$_POST['description'];
$project_title =$_POST['project_title'];
$image =$_POST['image'];
$project_link =$_POST['project_link'];



$sql = "INSERT INTO `project`( `name`, `description`, `project_title`, `image`, `project_link`) VALUES ('$name','$description','$project_title','$image','$project_link')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}



?>