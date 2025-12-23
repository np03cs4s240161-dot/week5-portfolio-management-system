<?php
require 'header.php';
require 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['skills'])) {
            throw new Exception("All fields are required.");
        }

        $name = formatName($_POST['name']);
        $email = validateEmail($_POST['email']);
        $skills = cleanSkills($_POST['skills']);

        saveStudent($name, $email, $skills);

        $message = "Student added successfully!";
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h2>Add Student Info</h2>
<p><strong><?= $message ?></strong></p>

<form method="POST">
    Name:<br>
    <input type="text" name="name"><br><br>

    Email:<br>
    <input type="text" name="email"><br><br>

    Skills (comma-separated):<br>
    <textarea name="skills"></textarea><br><br>

    <input type="submit" value="Save Student">
</form>

<?php require 'footer.php'; ?>
