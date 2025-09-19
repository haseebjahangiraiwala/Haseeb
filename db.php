<?php
$host = "localhost";
$user = "uybgebsfyzi4d";
$pass = "urx5brsipml8";
$dbname = "dblumgyqe46blq";
 
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
