<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/form_ajout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Info</title>
</head>
<body>
    <div class="conteneur">
        <div class="nav-gauche">
            
            <img class="logo" src="../image/logoPSE.png">
            <nav>
                <div class="nav-element active">
                <i class="fas fa-user-plus "></i>
                    <a  href="form_ajout.php" class="active">Ajout Etudiant</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-user-minus couleur"></i>
                    <a  href="form_supprimer.php">Supprimer un Etudiant</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-users couleur"></i> 
                    <a  href="#">Liste Etudiant</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-info-circle couleur"></i>
                    <a  href="#">Informations</a> 
                </div>
            </nav>
        </div>
        <div class="partie-droite">
        <div class="right-navbar">
                <div class="first-part">
                    <i class="fas fa-bars"></i>
                    <div class="separator"></div>
                    <i class="fas fa-graduation-cap"></i>
                    <span>Portail de Services aux Etudiants </span>
                </div>
                <div class="second-part">
                    <i class="fas fa-user"></i>
                    <span>Souleymane Fall</span>
                </div>
            </div>
            <div class="contenu-milieu">
                <div class="gauche-milieu">
                    <div class="first-line">
                        <i class="fas fa-user-plus "></i>
                        <span>Liste  des Etudiants</span>
                    </div>
                    <?php
                        require("config.php");
                        $connexion = connect_db();
                        $requete = "SELECT * FROM Etudiant";
                        $resultat = mysqli_query($connexion, $requete);
                    ?>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Code_etudiant</th>
                            <th>Prenom</th>
                            <th>Nom</th>
                            <th>Email</th>
                        </tr>
                        <?php while ($etudiant = mysqli_fetch_array($resultat)) {?>
                            <tr>
                                <td><?php echo $etudiant['id_etudiant'];?></td>
                                <td><?php echo $etudiant['code_etudiant'];?></td>
                                <td><?php echo $etudiant['prenom'];?></td>
                                <td><?php echo $etudiant['nom'];?></td>
                                <td><?php echo $etudiant['email'];?></td>
                                <td>
                                    <a href="form_modifier.php?id=<?php echo $etudiant['id_etudiant'];?>">Modifier</a>
                                    <a href="form_supprimer.php?id=<?php echo $etudiant['id_etudiant'];?>">Supprimer</a>
                                </td>
                            </tr>
                        <?php }?>
                    </table>
                </div>
                </div>
            </div>
    </div>
</body>
</html>