<?php
// config/db.php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";             // change if your MySQL has a password
$DB_NAME = "habitapp_db";  // the DB you created

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
  die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
