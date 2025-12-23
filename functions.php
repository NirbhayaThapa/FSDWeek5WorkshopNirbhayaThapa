<?php

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $skillsString = implode("|", $skillsArray);
    $data = "$name,$email,$skillsString" . PHP_EOL;
    file_put_contents("students.txt", $data, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }

    $allowedTypes = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;

    $fileSize = $file['size'];
    $fileName = $file['name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedTypes)) {
        throw new Exception("Invalid file type.");
    }

    if ($fileSize > $maxSize) {
        throw new Exception("File size exceeds 2MB.");
    }

    $newName = "portfolio_" . time() . "." . $fileExt;
    $destination = "uploads/" . $newName;

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $newName;
}
