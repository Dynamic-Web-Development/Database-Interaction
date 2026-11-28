<?php
// Same local connection structure as the practice project.
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'hamroposaak';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die('Database connection failed.');
}
mysqli_set_charset($conn, 'utf8mb4');
date_default_timezone_set('Asia/Kathmandu');
