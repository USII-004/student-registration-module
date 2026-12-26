<?php

// Saves one new student to the database
function registerStudent(PDO $pdo, array $student): void
{
    // The :names are placeholders. Sending values separately from the SQL
    // protects against an attack called SQL injection.
    $sql = "INSERT INTO students
            (admission_number, first_name, last_name, date_of_birth,
             gender, class_name, email)
            VALUES
            (:admission_number, :first_name, :last_name, :date_of_birth,
             :gender, :class_name, :email)";

    // Email is optional, so store NULL (no value) if it was left empty
    if ($student["email"] === "") {
        $student["email"] = null;
    }

    $statement = $pdo->prepare($sql);
    $statement->execute($student);
}