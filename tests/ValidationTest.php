<?php

// Import PHPUnit's TestCase class.
// TestCase provides built-in methods (assertions) for writing and running tests.
use PHPUnit\Framework\TestCase;

// Include the validation.php file containing the validateStudent() function.
// __DIR__ represents the directory where the current test file is located.
require_once __DIR__ . "/../src/validation.php";

// Define a test class named ValidationTest.
// It extends PHPUnit's TestCase class, allowing us to use PHPUnit testing methods.
class ValidationTest extends TestCase
{
    // Define a private helper method named validStudent().
    // The method returns an array containing valid student registration information.
    // Private means this method can only be accessed within this class.
    private function validStudent(): array
    {
        // Return an associative array containing sample student information.
        // This data will be reused across multiple test methods.
        return [
            "admission_number" => "ADM001",  // A valid student admission number.
            "first_name" => "Ada",           // A valid student first name.
            "last_name" => "Obi",             // A valid student last name.
            "date_of_birth" => "2012-05-10", // A valid student date of birth.
            "gender" => "Female",             // A valid student gender.
            "class_name" => "JSS1",           // A valid student class.
            "email" => "ada@example.com",     // A sample student email address.
        ];
    }

    // Test whether a student with all required fields properly completed
    // passes the validation process.
    // : void indicates that this method does not return a value.
    public function testCompleteStudentPasses(): void
    {
        // Call validStudent() to get a complete student data array.
        // Pass the student data to validateStudent() for validation.
        // assertSame([], ...) checks that the returned result is exactly an empty array.
        // An empty array means no validation errors were found.
        $this->assertSame([], validateStudent($this->validStudent()));
    }

    // Test whether every mandatory student registration field is required.
    public function testEachMandatoryFieldIsRequired(): void
    {
        // Create an array containing all the mandatory student registration fields.
        // These are the fields that must contain values before registration can proceed.
        $fields = ["admission_number", "first_name", "last_name",
            "date_of_birth", "gender", "class_name"];

        // Loop through each mandatory field in the $fields array.
        // $field represents the current field being tested.
        foreach ($fields as $field) {

            // Get a fresh copy of valid student information.
            // This ensures that each field is tested independently.
            $student = $this->validStudent();

            // Set the current field's value to an empty string.
            // This simulates a situation where a user fails to provide that field.
            $student[$field] = "";

            // Validate the modified student information.
            // assertArrayHasKey() checks whether the returned errors array
            // contains the current field as one of its keys.
            // If the field is mandatory, a validation error should exist for it.
            $this->assertArrayHasKey($field, validateStudent($student));
        }
    }

    // Test whether a field containing only whitespace characters is rejected.
    public function testSpacesOnlyAreRejected(): void
    {
        // Retrieve a fresh copy of valid student information.
        $student = $this->validStudent();

        // Replace the student's first name with three spaces.
        // Although spaces have been entered, there is no actual name value.
        $student["first_name"] = "   ";

        // Validate the student information.
        // assertArrayHasKey() checks whether the validation errors array
        // contains "first_name".
        // This confirms that whitespace-only values are rejected.
        $this->assertArrayHasKey("first_name", validateStudent($student));
    }

    // Test whether the email field is optional during student registration.
    public function testEmailIsOptional(): void
    {
        // Retrieve a fresh copy of valid student information.
        $student = $this->validStudent();

        // Set the email field to an empty string.
        // This simulates a student registering without providing an email address.
        $student["email"] = "";

        // Validate the student information.
        // assertSame([], ...) checks that the validation function returns
        // exactly an empty array, meaning no validation errors were found.
        // This confirms that leaving the email field empty does not cause
        // the student registration validation to fail.
        $this->assertSame([], validateStudent($student));
    }
}