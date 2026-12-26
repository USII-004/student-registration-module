<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/students.php";
require __DIR__ . "/../src/helpers.php";

// Get the students before building the page
$students = getAllStudents(getConnection());
?>
<?php
$pageTitle = "All students";
require __DIR__ . "/../src/header.php";
?>
<?php if (empty($students)): ?>
    <p>No students yet. <a href="register.php">Register the first one</a>.</p>
<?php else: ?>
    <p><label>Search by name, number or class
        <input type="search" id="search"></label></p>
    <div class="panel">
        <table>
            <thead>
                <tr><th>Name</th><th>Admission number</th><th>Class</th></tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><a href="view.php?id=<?= (int) $student["id"] ?>"><?= e($student["first_name"] . " " . $student["last_name"]) ?></a></td>
                        <td><?= e($student["admission_number"]) ?></td>
                        <td><?= e($student["class_name"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
    // Hide rows that don't contain what was typed
    document.getElementById("search").addEventListener("input", function () {
        const term = this.value.toLowerCase();
        document.querySelectorAll("tbody tr").forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(term);
        });
    });
    </script>
<?php endif; ?>
<?php require __DIR__ . "/../src/footer.php"; ?>