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
<?php
$pageTitle = "Register a student";
require __DIR__ . "/../src/header.php";
?>
<?php if (isset($_GET["success"])): ?>
    <p class="success">Student registered successfully.</p>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<div class="panel">
    <?php
    $action = "register.php";
    $buttonText = "Register student";
    require __DIR__ . "/../src/student_form.php";
    ?>
</div>
<?php require __DIR__ . "/../src/footer.php"; ?>