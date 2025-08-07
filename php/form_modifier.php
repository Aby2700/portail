<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Étudiant</title>
</head>
<body>
    <?php
        require("config.php");
        $connexion = connect_db();

        // Vérifier si l'ID est fourni
        if (!isset($_GET['id'])) {
            die("Aucun ID fourni !");
        }

        $id = intval($_GET['id']); // Sécuriser l'ID

        // Récupérer les données actuelles associées à l'ID
        $sqlSelect = "SELECT * FROM Etudiant WHERE id_etudiant = ?";
        $stmtSelect = mysqli_prepare($connexion, $sqlSelect);
        mysqli_stmt_bind_param($stmtSelect, "i", $id);
        mysqli_stmt_execute($stmtSelect);
        $resultat = mysqli_stmt_get_result($stmtSelect);

        if ($etudiant = mysqli_fetch_assoc($resultat)) {
            $code_etudiant = $etudiant['code_etudiant'];
            $prenom = $etudiant['prenom'];
            $nom = $etudiant['nom'];
            $email = $etudiant['email'];
            $date_naissance = $etudiant['date_naissance'];
            $telephone = $etudiant['telephone'];
            $adresse = $etudiant['adresse'];
            $photo_etudiant = $etudiant['photo_etudiant'];
            $id_user = $etudiant['id_user'];
        } else {
            die("Aucun étudiant trouvé pour cet ID !");
        }

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nouveauCodeEtudiant = $_POST['code_etudiant'];
            $nouveauPrenom = $_POST['prenom'];
            $nouveauNom = $_POST['nom'];
            $nouvelEmail = $_POST['email'];
            $nouvelleDateNaissance = $_POST['date_naissance'];
            $nouveauTelephone = $_POST['telephone'];
            $nouvelleAdresse = $_POST['adresse'];
            $nouvellePhotoEtudiant = $_POST['photo_etudiant'];
            $nouvelIdUser = $_POST['id_user'];

            // Mettre à jour dans la base de données
            $sqlUpdate = "UPDATE Etudiant SET code_etudiant = ?, prenom = ?, nom = ?, email = ?, date_naissance = ?, telephone = ?, adresse = ?, photo_etudiant = ?, id_user = ? WHERE id_etudiant = ?";
            $stmtUpdate = mysqli_prepare($connexion, $sqlUpdate);
            mysqli_stmt_bind_param($stmtUpdate, "sssssssssi", $nouveauCodeEtudiant, $nouveauPrenom, $nouveauNom, $nouvelEmail, $nouvelleDateNaissance, $nouveauTelephone, $nouvelleAdresse, $nouvellePhotoEtudiant, $nouvelIdUser, $id);
            mysqli_stmt_execute($stmtUpdate);

            if (mysqli_stmt_affected_rows($stmtUpdate) > 0) {
                $message = "L'étudiant a été mis à jour avec succès.";
                // Mettre à jour les données affichées
                $code_etudiant = $nouveauCodeEtudiant;
                $prenom = $nouveauPrenom;
                $nom = $nouveauNom;
                $email = $nouvelEmail;
                $date_naissance = $nouvelleDateNaissance;
                $telephone = $nouveauTelephone;
                $adresse = $nouvelleAdresse;
                $photo_etudiant = $nouvellePhotoEtudiant;
                $id_user = $nouvelIdUser;
            } else {
                $message = "Aucune modification détectée.";
            }
        }

        mysqli_close($connexion);
    ?>
    <h1>Modifier un Étudiant</h1>
    <?php if (isset($message)) : ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <label for="code_etudiant">Code Étudiant :</label><br>
        <input type="text" id="code_etudiant" name="code_etudiant" value="<?php echo htmlspecialchars($code_etudiant); ?>" required><br><br>

        <label for="prenom">Prénom :</label><br>
        <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom); ?>" required><br><br>

        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required><br><br>

        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        <label for="date_naissance">Date de Naissance :</label><br>
        <input type="date" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($date_naissance); ?>" required><br><br>

        <label for="telephone">Téléphone :</label><br>
        <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($telephone); ?>" required><br><br>

        <label for="adresse">Adresse :</label><br>
        <textarea id="adresse" name="adresse" rows="4" cols="50" required><?php echo htmlspecialchars($adresse); ?></textarea><br><br>

        <label for="photo_etudiant">Photo Étudiant (URL) :</label><br>
        <input type="text" id="photo_etudiant" name="photo_etudiant" value="<?php echo htmlspecialchars($photo_etudiant); ?>" required><br><br>

        <label for="id_user">ID Utilisateur :</label><br>
        <input type="text" id="id_user" name="id_user" value="<?php echo htmlspecialchars($id_user); ?>" required><br><br>

        <input type="submit" value="Enregistrer les modifications">
    </form>
</body>
</html>
