<?php
include 'db.php';

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$coursename = $_POST['coursename'];
$enrollmentname = $_POST['enrollmentname'];

$conn->query("INSERT INTO student (FirstName, LastName, Email)
              VALUES ('$firstname', '$lastname', '$email')");

$studentId = $conn->insert_id;

$conn->query("INSERT INTO enrollment (StudentId, CourseName, EnrollmentName)
              VALUES ('$studentId', '$coursename', '$enrollmentname')");

header("Location: index.php");
?>