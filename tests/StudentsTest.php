<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../src/students.php";

class StudentsTest extends TestCase
{
    private PDO $pdo;

    // Runs before each test, giving every test an empty table
    protected function setUp(): void
    {
        $this->pdo = new PDO("sqlite::memory:");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // A simplified copy of the real table, keeping the UNIQUE rule
        $this->pdo->exec("CREATE TABLE students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            admission_number TEXT NOT NULL UNIQUE,
            first_name TEXT NOT NULL,
            last_name TEXT NOT NULL,
            date_of_birth TEXT NOT NULL,
            gender TEXT NOT NULL,
            class_name TEXT NOT NULL,
            email TEXT NULL
        )");
    }

    // Sample student used by the tests
    private function student(string $admissionNumber): array
    {
        return [
            "admission_number" => $admissionNumber,
            "first_name" => "Ada",
            "last_name" => "Obi",
            "date_of_birth" => "2012-05-10",
            "gender" => "Female",
            "class_name" => "JSS1",
            "email" => "",
        ];
    }

    public function testNewAdmissionNumberIsSaved(): void
    {
        registerStudent($this->pdo, $this->student("ADM001"));

        $this->assertTrue(admissionNumberExists($this->pdo, "ADM001"));
    }

    public function testDuplicateAdmissionNumberIsRejected(): void
    {
        registerStudent($this->pdo, $this->student("ADM001"));

        // We expect the second registration to fail
        $this->expectException(DomainException::class);
        registerStudent($this->pdo, $this->student("ADM001"));
    }
  
      public function testAllStudentsAreListedByLastName(): void
    {
        registerStudent($this->pdo, $this->student("ADM001")); // last name Obi

        $second = $this->student("ADM002");
        $second["last_name"] = "Ade"; // should be listed before Obi
        registerStudent($this->pdo, $second);

        $students = getAllStudents($this->pdo);

        $this->assertCount(2, $students);
        $this->assertSame("Ade", $students[0]["last_name"]);
    }
      public function testStudentCanBeRetrievedById(): void
    {
        registerStudent($this->pdo, $this->student("ADM001"));

        // The first record in an empty table gets ID 1
        $student = getStudentById($this->pdo, 1);

        $this->assertSame("ADM001", $student["admission_number"]);
    }

    public function testUnknownIdReturnsNull(): void
    {
        $this->assertNull(getStudentById($this->pdo, 999));
    }
      public function testStudentDetailsCanBeUpdated(): void
    {
        registerStudent($this->pdo, $this->student("ADM001"));

        // Change the class, then save
        $changed = $this->student("ADM001");
        $changed["class_name"] = "JSS2";
        updateStudent($this->pdo, 1, $changed);

        $saved = getStudentById($this->pdo, 1);

        $this->assertSame("JSS2", $saved["class_name"]);
        $this->assertSame("ADM001", $saved["admission_number"]);
    }

      public function testStudentCanKeepOwnAdmissionNumber(): void
    {
        registerStudent($this->pdo, $this->student("ADM001"));

        // Change the name but keep the same admission number
        $changed = $this->student("ADM001");
        $changed["first_name"] = "Chioma";
        updateStudent($this->pdo, 1, $changed);

        $this->assertSame("Chioma", getStudentById($this->pdo, 1)["first_name"]);
    }

    public function testStudentCannotTakeAnotherAdmissionNumber(): void
    {
        registerStudent($this->pdo, $this->student("ADM001")); // ID 1
        registerStudent($this->pdo, $this->student("ADM002")); // ID 2

        // Student 2 tries to use student 1's number
        $this->expectException(DomainException::class);
        updateStudent($this->pdo, 2, $this->student("ADM001"));
    }  
}