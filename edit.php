<?php include("connexion.php"); ?>

<?php
$etudiant = [
    'id' => '',
    'matricule' => '',
    'nom' => '',
    'prenom' => '',
    'filiere' => '',
    'niveau' => '',
    'photo_bac' => '',
];


// récupérer la etudiant
if (isset($_GET['id']) && !isset($_POST['update'])) {

    $id = $_GET['id'];

    $query = $bdd->prepare("SELECT * FROM etudiants WHERE id = ?");
    $query->execute([$id]);

    $etudiant = $query->fetch(PDO::FETCH_ASSOC);
}


// mise à jour
if (
    isset($_POST['update']) &&
    !empty($_POST['matricule']) &&
    !empty($_POST['nom']) &&
    !empty($_POST['prenom']) &&
    !empty($_POST['filiere']) &&
    
    !empty($_POST['niveau'])
) {

    $id = $_POST['id'];

    // gestion image
    $imageName = $_POST['ancienne_image'];

    if (!empty($_FILES['image']['name'])) {

        $imageName = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "images/" . $imageName);
    }

    $update = $bdd->prepare(
        "UPDATE etudiants 
        SET nom = ?, matricule = ?, prenom = ?, filiere = ?,niveau= ?,photo_bac = ?  
        WHERE id = ?"
    );

    $update->execute([
        $_POST['matricule'],
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['filiere'],
        $_POST['niveau'],
        $imageName,
        $id
    ]);

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier etudiant</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>

<div class="container">

<h1>Modifier une etudiant</h1>

<form action="edit.php" method="post" enctype="multipart/form-data">

<input type="hidden" name="id"
value="<?= htmlspecialchars($etudiant['id']) ?>">

<input type="hidden" name="ancienne_image"
value="<?= htmlspecialchars($etudiant['photo_bac']) ?>">

<div class="mb-3">
<label>matricule</label>
<input type="text" name="matricule" class="form-control"
value="<?= htmlspecialchars($etudiant['matricule']) ?>">
</div>



<div class="mb-3">
<label>Nom</label>
<input type="text" name="nom" class="form-control"
value="<?= htmlspecialchars($etudiant['nom']) ?>">
</div>


<div class="mb-3">
<label>prenom</label>
<input type="text" name="prenom" class="form-control"
value="<?= htmlspecialchars($etudiant['prenom']) ?>">
</div>



<div class="mb-3">
<label>filiere</label>

<select name="filiere" class="form-control">

<option value="SIL"
<?= ($etudiant['filiere']=="SIL")?"selected":"" ?>>
SIL
</option>

<option value="ASSRI"
<?= ($etudiant['filiere']=="ASSRI")?"selected":"" ?>>
ASSRI
</option>

<option value="GEI"
<?= ($etudiant['filiere']=="GEI")?"selected":"" ?>>
GEI
</option>

<option value="SD"
<?= ($etudiant['filiere']=="SD")?"selected":"" ?>>
SD
</option>

</select>

</div>

<div class="mb-3">
<label>Niveau</label>

<select name="niveau" class="form-control">

<option value="L1"
<?= ($etudiant['niveau']=="L2")?"selected":"" ?>>
L1
</option>

<option value="L2"
<?= ($etudiant['niveau']=="L2")?"selected":"" ?>>
L2
</option>

<option value="L3"
<?= ($etudiant['niveau']=="L3")?"selected":"" ?>>
L3
</option>


</select>

</div>

<div class="mb-3">
<label>photo_bac</label>
<input type="file" name="photo_bac" class="form-control">
</div>

<button class="btn btn-success" name="update">
Mettre à jour
</button>

<a href="index.php" class="btn btn-secondary">
Annuler
</a>

</form>

</div>

</body>
</html>