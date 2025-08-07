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
                    <a  href="#"   class="formation" >Ajouter formation</a> 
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
            <div class="contenu-milieu">
                <div class="gauche-milieu">
                    <div class="first-line">
                        <i class="fas fa-user-plus "></i>
                        <span>Ajouter une formation</span>
                    </div>
                    <div class="formulaire">
                        <form action="traitementajout.php">
                            <div class="lesdeux">
                                <div class="premier">

                                    <label for="code_etudiant">Libelle formation</label><br>
                                    <input type="text" name="code_etudiant" id="code_etudiant"><br>
                                
                                   
                                </div>
                            </div>

                            <div class="button"><input type="button" value="Ajouter"><br></div>
                        </form>
                    </div>
                </di>
            </div>
    </div>
</body>
</html>