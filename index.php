<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Liste des etudiants</title>
</head>
<body>
    <div class="container">
     <h1> Liste des etudiants </h1>
     <a href="create.php" class="btn btn-primary"> Nouvel etudiant </a>
     
     <?php
     include("connexion.php");
     $stmt=$bdd->query ("Select * from etudiants");
     $etudiantss=$stmt->fetchAll(PDO::FETCH_ASSOC);
     ?>
    <table class="table">
        <thead>
            <tr>
              
              <th> matricule </th>
              <th> nom </th>
              <th> prenom </th>
             <th> filiere</th>
             <th> niveau </th>
              <th> photo_bac </th>
              <th> Actions </th>
            </tr>
        </thead>
<tbody>
       
        <?php
        foreach ($etudiantss as $etudiants) {
        ?>
         <tr>
             <td> <?php echo $etudiants ['matricule'];?></td>
             <td> <?php echo $etudiants ['nom'];?></td>
             <td> <?php echo $etudiants ['prenom'];?></td>
             <td> <?php echo $etudiants ['filiere'];?></td>
             <td> <?php echo $etudiants ['niveau'];?></td>
             <td> <img src="photo_bacs/<?php echo $etudiants['photo_bac']; ?>" width="80"> </td>
          

          <td> 
          <a href="edit.php?id=<?php echo $etudiants['id']?>"class="btn btn-warning"> Modifier </a>                 
          <a href="delete.php?id=<?= $etudiants['id'] ?>" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette etudiants?')"> Supprimer</a>
          </td>
        </tr>
        <?php    
        }
        ?>


</tbody> 

    </table>
 </div>
    
</body>
</html>