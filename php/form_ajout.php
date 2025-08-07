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
                    <a  href="#">Ajouter formation</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-users couleur"></i> 
                    <a  href="listeetudiant.php">Liste Etudiant</a> 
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
                        <span>Ajouter un Etudiant</span>
                    </div>
                    <div class="formulaire">
                        <form action="traitementajout.php" method="post">
                            <div class="lesdeux">
                                <div class="premier">
                                    <label for="code_etudiant">code_etudiant</label><br>
                                    <input type="text" name="code_etudiant" id="code_etudiant"><br>
                                
                                    <label for="prenom">prenom</label><br>
                                    <input type="text" name="prenom" id="prenom"><br>
                            
                                    <label for="nom">Nom</label><br>
                                    <input type="text" name="nom" id="nom"><br>
                                
                                    <label for="email">email</label><br>
                                    <input type="email" name="email" id="email"><br>

                                    <label for="date_naissance">Date de naisance</label><br>
                                    <input type="date_naissance" name="date_naissance" id="date_naissance"><br>
                            
                                    <label for="telephone">telephone</label><br>
                                    <input type="tel" name="telephone" id="telephone"><br>

                                </div>
                                <div class="deuxieme">
                                    <label for="adresse">adresse</label><br>
                                    <input type="text" name="adresse" id="adresse"><br>

                                    <label for="libelle_role">Photo etudiant</label><br>
                                    <input type="text" name="photo_etudiant" id="libelle_role"><br>
                                
                                    <label for="id">Identifiant de l'utilisateur</label><br>
                                    <input type="text" name="id_user" id="id"><br>
                            
                                   

                                </div>
                            </div>

                            <div class="button"><input type="submit" name="ajouter" value="Ajouter"><br></div>
                        </form>
                    </div>
                </di>
            </div>
    </div>
</body>
</html>