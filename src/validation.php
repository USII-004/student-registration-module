<?php

// Define a function named validateStudent that accepts an array of student data.
// The function returns an array containing validation errors, if any.
function validateStudent(array $data): array
{
    // Define an associative array containing all the fields that are required
    // Each key represents the actual field name, while its value is a
    // human-readable label used when displaying error messages.
    $requiredFields = [
        "admission_number" => "Admission number", // Student's admission number is required.
        "first_name" => "First name",             // Student's first name is required.
        "last_name" => "Last name",               // Student's last name is required.
        "date_of_birth" => "Date of birth",       // Student's date of birth is required.
        "gender" => "Gender",                     // Student's gender is required.
        "class_name" => "Class",                  // Student's class is required.
    ];

    // Initialize an empty array to store validation errors.
    // If a required field is missing or empty, its error message will be stored here.
    $errors = [];

    // Loop through each required field and its corresponding label.
    // $field represents the array key (e.g., "first_name").
    // $label represents the readable field name (e.g., "First name").
    foreach ($requiredFields as $field => $label) {

        // Retrieve the value of the current field from the submitted student data.
        // The null coalescing operator (??) returns an empty string ("") if the field
        // does not exist in the submitted data.
        // trim() removes whitespace from the beginning and end of the value.
        $value = trim($data[$field] ?? "");

        // Check whether the field's value is an empty string after removing whitespace.
        // This catches both missing fields and fields containing only spaces.
        if ($value === "") {

            // If the field is empty, add an error message to the $errors array.
            // The field name becomes the array key, while the label is used in the message.
            // Example: $errors["first_name"] = "First name is required."
            $errors[$field] = "$label is required.";
        }
    }

    // Return the errors array after checking all required fields.
    // If no validation errors were found, an empty array is returned.
    return $errors;
}