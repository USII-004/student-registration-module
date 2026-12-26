<?php
// Load e(). require_once won't load it again if a page already has
require_once __DIR__ . "/helpers.php";

// These variables come from the page that includes this form.
// The notes below help VS Code understand them.
/** @var string $action */
/** @var string $buttonText */
/** @var array $student */
?>

<!-- The value attributes keep what was typed if there is an error -->
<!-- $action and $buttonText are set by the page that includes this form -->
<form method="post" action="<?= e($action) ?>">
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

    <button type="submit"><?= e($buttonText) ?></button>
</form>