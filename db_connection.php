<?php
// This file will be used to connect the website to the database
$DB_HOST = "localhost";
$DB_NAME = "catering_service";
$DB_USERNAME = "root";
$DB_PASSWORD = "";

// Connection
$conn = mysqli_connect($DB_HOST, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

if (!$conn) {
    die("Failed to connect to the database: " . mysqli_connect_error());
} else {
    //echo "Successfully connected to the database";
}
?>
