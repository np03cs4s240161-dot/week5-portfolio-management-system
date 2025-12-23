<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format.");
    }
    return $email;
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $record = [
        'name' => $name,
        'email' => $email,
        'skills' => $skillsArray
    ];

    $data = json_encode($record) . PHP_EOL;

    if (file_put_contents('students.txt', $data, FILE_APPEND) === false) {
        throw new Exception("Unable to save student data.");
    }
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedTypes)) {
        throw new Exception("Only PDF, JPG, PNG allowed.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size must be under 2MB.");
    }

    $newName = time() . "_" . basename($file['name']);
    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception("File upload failed.");
    }

    return "File uploaded successfully: $newName";
}
