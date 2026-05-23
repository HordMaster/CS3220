<?php

if (empty($_POST["Fname"])) {
    die("First Name is required");
}

if (empty($_POST["Lname"])) {
    die("Last Name is required");
}

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    die("Valid email is required");
}

if (strlen($_POST["password"]) < 8) {
    die("Password must be at least 8 characters");
}

if (!preg_match("/[a-z]/i", $_POST["password"])) {
    die("Password must contain at least one letter");
}

if (!preg_match("/[0-9]/", $_POST["password"])) {
    die("Password must contain at least one number");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Passwords must match");
}

$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

$mysqli = require __DIR__ . "/database.php";

$sql = "INSERT INTO Users (Fname, Lname, email, password_hash) VALUES (?, ?, ?, ?)";

$stmt = $mysqli->stmt_init();

if (! $stmt->prepare($sql)) {
    die("SQL error: " . $mysqli->error);
}

$stmt->bind_param("ssss", $_POST["Fname"], $_POST["Lname"], $_POST["email"], $password_hash);

if ($stmt->execute()) {
    header("Location: Register-Success.php");
    exit;
}

else {
    die($mysqli->error . " " . $mysqli->errno);
}