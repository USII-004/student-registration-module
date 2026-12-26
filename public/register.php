<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/validation.php";
require __DIR__ . "/../src/students.php";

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

// Makes text safe to display, so typed code cannot run in the page
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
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

    <!-- The value attributes keep what was typed if there is an error -->
    <form method="post" action="register.php">
        <p><label>Admission number:
            <input type="text" name="admission_number" maxlength="30"
                   value="<?= e($student["admission_number"]) ?>"></label></p>

        <p><label>First name:
            <input type="text" name="first_name" maxlength="50"
                   value="<?= e($student["first_name"]) ?>"></label></p>

        <p><label>Last name:
            <input type="text" name="last_name" maxlength="50"
                   value="<?= e($student["last_name"]) ?>"></label></p>

        <p><label>Date of birth:
            <input type="date" name="date_of_birth"
                   value="<?= e($student["date_of_birth"]) ?>"></label></p>

        <p><label>Gender:
            <select name="gender">
                <option value="">Select</option>
                <option value="Female" <?= $student["gender"] === "Female" ? "selected" : "" ?>>Female</option>
                <option value="Male" <?= $student["gender"] === "Male" ? "selected" : "" ?>>Male</option>
            </select></label></p>

        <p><label>Class:
            <input type="text" name="class_name" maxlength="30"
                   value="<?= e($student["class_name"]) ?>"></label></p>

        <p><label>Email (optional):
            <input type="email" name="email" maxlength="100"
                   value="<?= e($student["email"]) ?>"></label></p>

        <button type="submit">Register</button>
    </form>
</body>
</html>