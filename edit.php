<?php
include 'db.php';
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM student 
                        JOIN enrollment 
                        ON student.StudentId = enrollment.StudentId
                        WHERE student.StudentId = $id");

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Edit Student & Enrollment</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="update.php">
                <input type="hidden" name="id" value="<?= $row['StudentId']; ?>">

                <div class="row">
                    <div class="col-md-4">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control"
                               value="<?= $row['FirstName']; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control"
                               value="<?= $row['LastName']; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= $row['Email']; ?>" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Course Name</label>
                        <input type="text" name="coursename" class="form-control"
                               value="<?= $row['CourseName']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Enrollment Name</label>
                        <input type="text" name="enrollmentname" class="form-control"
                               value="<?= $row['EnrollmentName']; ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Update</button>
                <a href="index.php" class="btn btn-secondary mt-3">Back</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>