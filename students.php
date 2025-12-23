<?php require 'header.php'; ?>

<h2>Student List</h2>

<?php
if (file_exists('students.txt')) {
    $lines = file('students.txt', FILE_IGNORE_NEW_LINES);

    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Name</th><th>Email</th><th>Skills</th></tr>";

    foreach ($lines as $line) {
        $student = json_decode($line, true);
        echo "<tr>";
        echo "<td>{$student['name']}</td>";
        echo "<td>{$student['email']}</td>";
        echo "<td>" . implode(", ", $student['skills']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No students found.</p>";
}
?>

<?php require 'footer.php'; ?>
