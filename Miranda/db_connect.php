<?php
$servername = "sql113.infinityfree.com";
$username = "if0_40258014"; // change if needed
$password = "Y0l90ugCBTW8Z0j";     // change if needed
$dbname = "if0_40258014_db_lose";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>