<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM student WHERE StudentId = $id");

header("Location: index.php");
?>