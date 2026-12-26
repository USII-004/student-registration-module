<?php

// a function to initiate database connection
function getConnection(): PDO
{
  // setup local credentials to locate databe with username as root and empty password
    $host = "localhost";
    $database = "student_registration";
    $username = "root";
    $password = "";

  // this tells PDO where the database is  
    $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

    // return the result of the database connection with an option to throw and error incase of one instad of failing silently.
    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}