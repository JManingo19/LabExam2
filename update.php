<?php
include 'db.php';

$id = $_POST['id'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$coursename = $_POST['coursename'];
$enrollmentname = $_POST['enrollmentname'];

$conn->query("UPDATE student 
              SET FirstName='$firstname', LastName='$lastname', Email='$email'
              WHERE StudentId=$id");

$conn->query("UPDATE enrollment 
              SET CourseName='$coursename', EnrollmentName='$enrollmentname'
              WHERE StudentId=$id");

header("Location: index.php");
?>