<?php

// Checks whether an admission number is taken.
// $ignoreId skips one student, so their own number doesn't count.
// Real IDs start at 1, so the default of 0 skips nobody.
function admissionNumberExists(PDO $pdo, string $admissionNumber, int $ignoreId = 0): bool
{
    $statement = $pdo->prepare(
        "SELECT COUNT(*) FROM students
         WHERE admission_number = :admission_number AND id != :id"
    );
    $statement->execute([
        "admission_number" => $admissionNumber,
        "id" => $ignoreId,
    ]);

    return $statement->fetchColumn() > 0;
}

// Saves one new student to the database
function registerStudent(PDO $pdo, array $student): void
{
    // Placeholders (:name) protect against SQL injection
    $sql = "INSERT INTO students
            (admission_number, first_name, last_name, date_of_birth,
             gender, class_name, email)
            VALUES
            (:admission_number, :first_name, :last_name, :date_of_birth,
             :gender, :class_name, :email)";

    // Email is optional, so store NULL if it was left empty
    if ($student["email"] === "") {
        $student["email"] = null;
    }

    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($student);
    } catch (PDOException $e) {
        // Code 23000 means a database rule was broken. Check whether
        // the rule was the unique admission number.
        if ($e->getCode() === "23000"
            && admissionNumberExists($pdo, $student["admission_number"])) {
            throw new DomainException("This admission number is already registered.");
        }

        // It was a different problem, so pass the original error on
        throw $e;
    }
}

// Returns every student, sorted by last name and then first name
function getAllStudents(PDO $pdo): array
{
    // query() is fine here because the SQL contains no user input
    $statement = $pdo->query(
        "SELECT * FROM students ORDER BY last_name, first_name"
    );

    // fetchAll() returns all matching rows as an array
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Returns one student by ID, or null if there is no such student
function getStudentById(PDO $pdo, int $id): ?array
{
    // The ID comes from the web address, so use a placeholder
    $statement = $pdo->prepare("SELECT * FROM students WHERE id = :id");
    $statement->execute(["id" => $id]);

    // fetch() gives one row, or false if nothing matched
    $student = $statement->fetch(PDO::FETCH_ASSOC);

    return $student ?: null;
}

// Saves changes to an existing student
function updateStudent(PDO $pdo, int $id, array $student): void
{
    // WHERE id = :id makes sure only this one student is changed
    $sql = "UPDATE students SET
                admission_number = :admission_number,
                first_name = :first_name,
                last_name = :last_name,
                date_of_birth = :date_of_birth,
                gender = :gender,
                class_name = :class_name,
                email = :email
            WHERE id = :id";

    // Email is optional, so store NULL if it was left empty
    if ($student["email"] === "") {
        $student["email"] = null;
    }

    $student["id"] = $id;

        try {
        $statement = $pdo->prepare($sql);
        $statement->execute($student);
    } catch (PDOException $e) {
        // 23000 means a database rule was broken
        if ($e->getCode() === "23000"
            && admissionNumberExists($pdo, $student["admission_number"], $id)) {
            throw new DomainException("This admission number is already registered.");
        }

        // A different problem, so pass the original error on
        throw $e;
    }
}