<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/validation.php";
require __DIR__ . "/../src/students.php";
require __DIR__ . "/../src/helpers.php";

$pdo = getConnection();

// The ID in the address tells us which student to edit
$id = (int) ($_GET["id"] ?? 0);
$existing = getStudentById($pdo, $id);

// Stop here if there is no such student
if ($existing === null) {
    http_response_code(404);
    exit("Student not found.");
}

$fields = ["admission_number", "first_name", "last_name",
    "date_of_birth", "gender", "class_name", "email"];

// Fill the form with the saved details
$student = [];
foreach ($fields as $field) {
    $student[$field] = $existing[$field] ?? "";
}

$errors = [];

// POST means the user clicked Save changes
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($fields as $field) {
        $student[$field] = trim($_POST[$field] ?? "");
    }

    // The same rules as registration
    $errors = validateStudent($student);

        // Save only if there are no validation errors
    if (empty($errors)) {
        try {
            updateStudent($pdo, $id, $student);

            // Go back to the details page
            header("Location: view.php?id=$id");
            exit;
        } catch (DomainException $e) {
            // Show the duplicate message above the form
            $errors["admission_number"] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <p><a href="view.php?id=<?= $id ?>">Cancel</a></p>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <?php
    // Settings for the shared form
    $action = "edit.php?id=$id";
    $buttonText = "Save changes";
    require __DIR__ . "/../src/student_form.php";
    ?>
</body>
</html>