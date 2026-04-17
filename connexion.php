<?php
$host="localhost";
$dbname="gestion_etudiants";
$username="root";
$password="";
try {
    $dsn="mysql:host=$host;dbname=$dbname";
    $bdd=new PDO($dsn, $username, $password);
    //echo "Connexion réussie";
}
catch(PDOExeption $e) {
    echo "Erreur". $e -> getMessage();
}
?>
