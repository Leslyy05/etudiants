<?php
include("connexion.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Vérifie si l'étudiant existe 
    $stmt = $bdd->prepare("SELECT * FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
    $etudiant = $stmt->fetch();

    if ($etudiant) {
        $delete = $bdd->prepare("DELETE FROM etudiants WHERE id = ?");
        $delete->execute([$id]);

        header("Location: index.php?message=suppression reussie");
        exit();
    } else {
        header("Location: index.php?message=etudiant introuvable");
        exit();
    }
} else {
    header("Location: index.php?message=id_invalide");
    exit();
}
?>