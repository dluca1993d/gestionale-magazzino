<?php
// -----------------COLLEGAMENTO PDO TRA PHP E DB-------------------

// Credenziali di connessione 
$host = "localhost"; // con XAMPP e` sempre localhost
$dbname = "db_magazzino"; // nome db
$user = "root"; // con XAMPP e` sempre root
$password = "";

// Gestisce gli errori: prova a connettersi al db, se fallisce cattura l'errore invece di bloccare tutto
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connessione fallita: " . $e->getMessage());
}

?>