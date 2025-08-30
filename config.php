<?php
$host = "localhost";
$user = "root";   // XAMPP मा default user
$pass = "Milan@1234";       // XAMPP मा default password खाली हुन्छ
$db   = "schools_here_system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
