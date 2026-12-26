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
<?php
$pageTitle = "Student details";
require __DIR__ . "/../src/header.php";
?>
<?php if ($student === null): ?>
    <p class="error">Student not found. Choose one from All students.</p>
<?php else: ?>
    <p><a class="button" href="edit.php?id=<?= $id ?>">Edit student</a></p>
    <div class="panel">
        <table>
            <?php foreach ($labels as $field => $label): ?>
                <tr>
                    <th><?= e($label) ?></th>
                    <td><?= e($student[$field] ?? "") ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . "/../src/footer.php"; ?>