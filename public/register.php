<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/validation.php";
require __DIR__ . "/../src/students.php";
require __DIR__ . "/../src/helpers.php";

$fields = ["admission_number", "first_name", "last_name",
    "date_of_birth", "gender", "class_name", "email"];

// Start with every field empty
$student = array_fill_keys($fields, "");
$errors = [];

// POST means the user clicked the Register button
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect what was typed and remove surrounding spaces
    foreach ($fields as $field) {
        $student[$field] = trim($_POST[$field] ?? "");
    }

    $errors = validateStudent($student);

        // Save only if there are no validation errors
    if (empty($errors)) {
        try {
            registerStudent(getConnection(), $student);

            // Reload so that refreshing doesn't submit the form again
            header("Location: register.php?success=1");
            exit;
        } catch (DomainException $e) {
            // Show the duplicate message with the other form errors
            $errors["admission_number"] = $e->getMessage();
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
</head>
<body>
    <h1>Register Student</h1>

    <?php if (isset($_GET["success"])): ?>
        <p style="color: green;">Student registered successfully.</p>
    <?php endif; ?>

    <!-- Show any validation errors -->
    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

        <?php
    // Settings for the shared form
    $action = "register.php";
    $buttonText = "Register";
    require __DIR__ . "/../src/student_form.php";
    ?>
</body>
</html>