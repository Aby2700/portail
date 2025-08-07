<?php
   echo "Bonjour  223";
    if($_POST && isset($_POST['ajouter'])) {
        echo "Bonjour";
        require("config.php");
        $connexion = connect_db();
        echo "hello";
   
        $code_etudiant = addslashes($_POST['code_etudiant']);
        $prenom = addslashes($_POST['prenom']);
        $nom = addslashes($_POST['nom']);
        var_dump($nom);
        $email = addslashes($_POST['email']);
        var_dump($email);
        $date_naissance = addslashes($_POST['date_naissance']);
        $telephone = addslashes($_POST['telephone']);
        $adresse = addslashes($_POST['adresse']);
        $photo_etudiant = addslashes($_POST['photo_etudiant']);
        $id_user = addslashes($_POST['id_user']); 

        $sql = "INSERT INTO Etudiant (code_etudiant, prenom, nom, email, date_naissance, telephone, adresse, photo_etudiant, id_user) 
                VALUES ('$code_etudiant', '$prenom', '$nom', '$email', '$date_naissance', '$telephone', '$adresse', '$photo_etudiant', '$id_user')";

    
        $resultat = mysqli_query($connexion, $sql);

       
        if ($resultat) {

            header("Location: form_ajout.php"); 
        } else {
            echo "Erreur lors de l'ajout de l'étudiant : " . mysqli_error($connexion);
        }
    }
?>