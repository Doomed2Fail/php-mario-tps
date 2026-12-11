<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mario_php_tp";

try {
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->exec("USE $dbname");

    $sql = "CREATE TABLE IF NOT EXISTS joueurs (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        prenom VARCHAR(30) NOT NULL,
        nom VARCHAR(30) NOT NULL,
        email VARCHAR(50),
        score INT(6) DEFAULT 0,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
