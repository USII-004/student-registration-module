<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/students.php";
require __DIR__ . "/../src/helpers.php";

// Get the students before building the page
$students = getAllStudents(getConnection());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Students</title>
</head>
<body>
    <h1>All Students</h1>
    <p><a href="index.php">Home</a> | <a href="register.php">Register a student</a></p>

    <?php if (empty($students)): ?>
        <p>No students have been registered yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Admission number</th>
                <th>Name</th>
                <th>Class</th>
            </tr>
            <!-- One table row for each student -->
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= e($student["admission_number"]) ?></td>
                                        <!-- The link passes this student's ID to view.php -->
                    <td><a href="view.php?id=<?= (int) $student["id"] ?>">
                        <?= e($student["first_name"] . " " . $student["last_name"]) ?>
                    </a></td>
                    <td><?= e($student["class_name"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>