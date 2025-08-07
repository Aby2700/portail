<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
    <link rel="stylesheet" href="../css/connexion.css">
</head>
<body>
    <div class="service_aut">
        <div class="logo">
            <img src="../image/logoUGB.png" alt="">
        </div>
        <div class="servicetext">
            Service d'Authentification Unique
        </div>
        
        <!-- Afficher les erreurs si elles existent -->
        <?php
            if (isset($_GET['error'])) {
                echo '<div style="color: red; text-align: center; margin-bottom: 20px;">' . htmlspecialchars($_GET['error']) . '</div>';
            }
        ?>

        <form action="formulaire.php" method="post" class="formulaire" onsubmit="return controleSaisie();">
            <div>
                <label for="email">Email institutionnel UGB</label><br>
                <input type="email" name="email" id="email" placeholder="EX:xxxxxx.xxxxxx@ugb.edu.sn" value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>"><br>
                <span id="erroremail"></span>
            </div>
            <div>
                <label for="password">Mot de passe</label><br>
                <input type="password" name="password" id="password" placeholder="**********"><br>
                <span id="errorpassword"></span>
            </div>
            <div class="lestext">
                <span class="actif"><a href="#">Activation mail UGB</a></span>
                <span class="actif"><a href="#">Mot de passe oublié ?</a></span>
            </div>
            <div>
                <input type="submit" id="button" value="Connexion">
            </div>
        </form>
    </div>
    <script src="../js/connexion.js"></script>
</body>
</html>
