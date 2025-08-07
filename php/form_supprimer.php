<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Étudiant</title>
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
            $prenom = $etudiant['prenom'];
            $nom = $etudiant['nom'];
        } else {
            die("Aucun étudiant trouvé pour cet ID !");
        }

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Supprimer l'étudiant de la base de données
            $sqlDelete = "DELETE FROM Etudiant WHERE id_etudiant = ?";
            $stmtDelete = mysqli_prepare($connexion, $sqlDelete);
            mysqli_stmt_bind_param($stmtDelete, "i", $id);
            mysqli_stmt_execute($stmtDelete);

            if (mysqli_stmt_affected_rows($stmtDelete) > 0) {
                echo "<p>L'étudiant a été supprimé avec succès.</p>";
                echo '<a href="liste_etudiants.php">Retour à la liste des étudiants</a>';
                exit;
            } else {
                echo "<p>Erreur lors de la suppression de l'étudiant.</p>";
            }
        }

        mysqli_close($connexion);
    ?>
    <h1>Supprimer un Étudiant</h1>
    <p>Êtes-vous sûr de vouloir supprimer l'étudiant suivant ?</p>
    <p><strong>Nom :</strong> <?php echo htmlspecialchars($nom); ?></p>
    <p><strong>Prénom :</strong> <?php echo htmlspecialchars($prenom); ?></p>
    <form action="" method="post">
        <input type="submit" value="Confirmer la suppression">
        <a href="liste_etudiants.php">Annuler</a>
    </form>
</body>
</html>
