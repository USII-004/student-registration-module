<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/students.php";
require __DIR__ . "/../src/helpers.php";

// Read the ID from the address, for example view.php?id=3
// (int) turns it into a whole number
$id = (int) ($_GET["id"] ?? 0);
$student = getStudentById(getConnection(), $id);

// 404 is the web's code for "not found"
if ($student === null) {
    http_response_code(404);
}

// Labels to show, matched to the database column names
$labels = [
    "admission_number" => "Admission number",
    "first_name" => "First name",
    "last_name" => "Last name",
    "date_of_birth" => "Date of birth",
    "gender" => "Gender",
    "class_name" => "Class",
    "email" => "Email",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
</head>
<body>
    <h1>Student Details</h1>
    <p><a href="students.php">Back to all students</a></p>

    <?php if ($student === null): ?>
        <p>Student not found.</p>
    <?php else: ?>
        <p><a href="edit.php?id=<?= $id ?>">Edit student</a></p>
        <table border="1" cellpadding="6">
            <?php foreach ($labels as $field => $label): ?>
                <tr>
                    <th><?= e($label) ?></th>
                    <!-- ?? "" shows a blank if there is no email -->
                    <td><?= e($student[$field] ?? "") ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>