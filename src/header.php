<?php
require_once __DIR__ . "/helpers.php";

// $pageTitle is set by the page that includes this header.
// The note below tells VS Code that it exists.
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Each page sets $pageTitle before including this file -->
    <title><?= e($pageTitle) ?></title>
    <!-- A font designed to be easy to read (needs internet) -->
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="students.php">All students</a>
    <a href="register.php">Register a student</a>
</nav>
<main>
    <h1><?= e($pageTitle) ?></h1>