<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Formulaire d'enregistrement d'une etudiant</title>
</head>
<body>
<div class="container">

    <h1>Nouvel etudiant</h1>

    <form method="POST" action="" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label class="form-label">matricule :</label>
            <input type="text" name="matricule" class="form-control" required>
        </div>
        
                <div class="mb-3">
                    <label class="form-label">Nom :</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

        <div class="mb-3">
            <label class="form-label">prenom :</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>

        
        <div class="mb-3">
            <label class="form-label">filiere :</label>
            <select name="filiere" class="form-control">
                <option value="SIL">SIL</option>
                <option value="ASSRI">ASSRI</option>
                <option value="GEI">GEI</option>
                <option value="SD">SD</option>
            </select>

        </div>
        <div class="mb-3">
            <label class="form-label">Niveau:</label>
            <select name="niveau" class="form-control">
                <option value="L1">L1</option>
                <option value="L2">L2</option>
                <option value="L3">L3</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">photo_bac :</label>
            <input type="file" name="photo_bac" class="form-control" required>
        </div>
        
        <a href="index.php" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>

<?php
include("connexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere = $_POST['filiere'];
    $niveau = $_POST['niveau'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $imageName = $_FILES['image']['name'];
        $tmpName   = $_FILES['image']['tmp_name'];

        if (!is_dir('images')) {
            mkdir('images', 0777, true);
        }

        move_uploaded_file($tmpName, 'images/' . $imageName);

    } else {
        $imageName = ''; 
    }


    $stmt = $bdd->prepare(
        "INSERT INTO etudiants ( matricule, nom,prenom, filiere,niveau,photo_bac) VALUES (?, ?, ?, ?, ?,?)"
    );

    $stmt->execute([ $matricule,$nom, $prenom,$filiere,$niveau, $imageName]);

    header("Location: index.php");
    exit();
}
?>

</div>
</body>
</html>