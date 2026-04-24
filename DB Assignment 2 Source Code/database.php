<?php
$host = "sql103.infinityfree.com";
$username = "if0_41702758";
$password = "Bailey10151015";
$database = "if0_41702758_db_todo";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>