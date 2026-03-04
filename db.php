<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Course Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4>Add Student & Enrollment</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="insert.php">
                <div class="row">
                    <div class="col-md-4">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Course Name</label>
                        <input type="text" name="coursename" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Enrollment Name</label>
                        <input type="text" name="enrollmentname" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success mt-3">Save</button>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>Student Enrollment List</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Enrollment</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM student 
                        JOIN enrollment 
                        ON student.StudentId = enrollment.StudentId";

                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?= $row['StudentId']; ?></td>
                        <td><?= $row['FirstName']." ".$row['LastName']; ?></td>
                        <td><?= $row['Email']; ?></td>
                        <td><?= $row['CourseName']; ?></td>
                        <td><?= $row['EnrollmentName']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['StudentId']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['StudentId']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>