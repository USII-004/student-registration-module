# Student Registration Module

A simple PHP and MySQL learning project.

## Features
- Register a student
- List students and view a student's details
- Update a student's details

## Business rules
- Admission number, first name, last name, date of birth, gender and class are mandatory.
- Email is optional.
- No two students can have the same admission number.

## Requirements
- XAMPP (Apache, MySQL and PHP)
- Composer
- Git

## Setup
<!-- The folder name matters because it appears in the web address -->
1. Place the project in `C:\xampp\htdocs\student-registration`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, click the SQL tab, paste the contents
   of `database/schema.sql` and click Go.
4. In a terminal in the project folder, install the testing tools:

   ```
   composer install
   ```

5. Visit `http://localhost/student-registration/public/`.

<!-- Change these if your MySQL login is different -->
Database login settings are in `src/db.php`.

## Running the tests

```
.\vendor\bin\phpunit
```

The tests use a temporary SQLite database, so real records are not changed.
If you see "could not find driver", enable `extension=pdo_sqlite` in `php.ini`.

## Project structure
- `public/`: pages opened in the browser
- `src/`: database, validation and student functions, and the shared form
- `tests/`: automated tests
- `database/`: SQL that creates the database

## Assumptions
- The system is used by one school, mainly by a staff member registering students.
- It runs locally on XAMPP, so no login or user roles are included.
- Each student has one admission number, which is unique across the whole school.
- Staff type the admission number; the system does not generate it.
- An admission number can be corrected later, as long as no other student has it.
- Admission number, first name, last name, date of birth, gender and class are mandatory. Email is optional.
- Gender is chosen from two options on the form: Female or Male.
- Class is typed as text (for example, JSS1), not chosen from a fixed list.
- Two students may share a name or email address.
- Deleting students is not required by the assignment, so it is not included.

## Known limitations
- For local learning use only; there is no login.
- The server does not yet check date or email formats, gender choices or text lengths.