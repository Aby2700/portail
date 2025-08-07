<?php
    require("config.php");
    $connexion = connect_db();

    // Récupérer les données envoyées par le formulaire
    $mdp = addslashes($_POST['password']);
    $mail = addslashes($_POST['email']);

    // Vérification des entrées
    if (empty($mdp) || empty($mail)) {
        header("Location: connexion.php?error=Veuillez+fournir+un+email+et+un+mot+de+pass&email=$mail");
        exit();
    }

    
    // Validation de l'email
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        header("Location: connexion.php?error=Format+de+l%27email+invalide&email=$mail");
        exit();
    }

    $mdp = mysqli_real_escape_string($connexion, $mdp);
    $mail = mysqli_real_escape_string($connexion, $mail);

   
    $requete = "SELECT * FROM user WHERE email = '$mail'";
    $resultat = mysqli_query($connexion, $requete);

    if (!$resultat) {
        die("Erreur dans la requête : " . mysqli_error($connexion));
    }

  
    if (mysqli_num_rows($resultat) == 0) {
        header("Location: connexion.php?error=Email+non+trouv%27&email=$mail");
        exit();
    }


    $etudiant = mysqli_fetch_assoc($resultat);
    if ($etudiant['password'] !== $mdp) {
        header("Location: connexion.php?error=Mot+de+pass+incorrect&email=$mail");
        exit();
    }

    // Requête SQL pour récupérer le rôle de l'utilisateur
    $requete_a = 
        "SELECT r.libelle_role 
        FROM user u, role r
        WHERE u.email = '$mail' 
        AND u.password = '$mdp' 
        AND u.id_role = r.id_role";
    $resultat_a = mysqli_query($connexion, $requete_a);

    if (!$resultat_a) {
        die("Erreur dans la requête : " . mysqli_error($connexion));
    }



    // Si l'email et le mot de passe sont corrects, vérifier le rôle
    if ($etudiant_a = mysqli_fetch_assoc($resultat_a)) {

        if ($etudiant_a['libelle_role'] == "etudiant") {
            header("Location: page.php");
        } else {
            header("Location: form_ajout.php");
        }
    } else {
        die("Erreur lors de la récupération du rôle.");
    }

    // Fermer la connexion
    mysqli_close($connexion);
?>
