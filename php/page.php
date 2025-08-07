<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/page.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Info</title>
</head>
<body>
    <div class="conteneur">
        <div class="nav-gauche">
            <img class="logo" src="../image/logoPSE.png">
            <nav>
                <div class="nav-element">
                    <i class="fas fa-user couleur"></i>
                    <a  href="page.php">Accueil</a> 
                </div>
                <div class="nav-element active">
                    <i class="fas fa-file-alt couleurBleue"></i>
                    <a  href="page.php" class="active">Inscription Administrative</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-file-alt couleur"></i>
                    <a  href="Inscription_pedagog.php">Inscription Pedagogique</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-eye couleur"></i> 
                    <a  href="#">Consultation de notes</a> 
                </div>
                <div class="nav-element">
                    <i class="fas fa-info-circle couleur"></i>
                    <a  href="#">Informations</a> 
                </div>
               
                <div class="nav-element">
                    <i class="fas fa-question-circle couleur"></i>
                    <a  href="#">Aide</a> 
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
                    <span>Seynabou Diallo</span>
                    <!-- <select  size=><option><a href="../index.php">Deconnexion</a></option> </select>                         -->
                </div>
            </div>
            <div class="contenu-milieu">
                <div class="gauche-milieu">
                    <div class="first-line">
                        <i class="fas fa-user"></i>
                        <span>Inscription administrative</span>
                    </div>
                    <div class="tabs">
                        <span class="active tab_button">Informations personnelles</span>
                        <span class="tab_button">Formations</span>
                    </div>
                    <div class="tab-contents">
                        <div class="tab-content">
                            <div class="centered-text">
                                <span class="marron">Veuiller remplir ce formulaire d'abord</span>
                                <span class="bleu">Les champs grises ne peuvent pas etre modifies.Les champs precedes de "
                                    <span class="rouge">*</span>" sont <span class="rouge">obligatoires</span>
                                </span>
                                <span class="bleu">Si vous y trouves des erreurs ,veuillez les signaler a la scolarite</span>
                            </div>


                            <form action="#">
                                
                                <div class="selects">
                                    <div class="select">
                                        <div class="select-entete">
                                            <span>Etat Civil</span>
                                            <i class="fas fa-caret-down"></i>
                                        </div>
                                        <div class="select-content">
                                            <form>
                                                <label for="student-code">Code Étudiant :</label>
                                                <input type="text" id="student-code" name="student-code" value="P32 457" readonly><br>
                                    
                                                <label for="ine">INE :</label>
                                                <input type="text" id="ine" name="ine" value="123456789" readonly><br>
                                    
                                                <label for="first-name">Prénom :</label>
                                                <input type="text" id="first-name" name="first-name" value="Seynabou" readonly><br>
                                    
                                                <label for="last-name">Nom :</label>
                                                <input type="text" id="last-name" name="last-name" value="Diallo" readonly><br>
                                    
                                                <label for="maiden-name">Nom de jeune fille :</label>
                                                <input type="text" id="maiden-name" name="maiden-name" value="N/A" readonly><br>
                                    
                                                <label for="dob">Date de naissance :</label>
                                                <input type="date" id="dob" name="dob" value="2002-12-19" readonly><br>
                                    
                                                <label for="cni">CNI :</label>
                                                <input type="text" id="cni" name="cni" value="1234567891234" readonly><br>
                                    
                                                <label for="gender">Sexe :</label>
                                                <select id="gender" name="gender" disabled>
                                                    <option value="femme" selected>Femme</option>
                                                    <option value="homme">Homme</option>
                                                </select><br>
                                    
                                                <label for="marital-status">Situation matrimoniale :</label>
                                                <select id="marital-status" name="marital-status" disabled>
                                                    <option value="celibataire" selected>Célibataire</option>
                                                    <option value="mariee">Mariée</option>
                                                    <option value="divorcee">Divorcée</option>
                                                </select><br>
                                    
                                                <label for="nationality">Nationalité :</label>
                                                <input type="text" id="nationality" name="nationality" value="Sénégalaise" readonly><br>
                                    
                                                <label for="profession">Profession :</label>
                                                <input type="text" id="profession" name="profession" value="Étudiante" readonly><br>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="select">
                                        <div class="select-entete">
                                            <span>Contacts</span>
                                            <i class="fas fa-caret-down"></i>
                                        </div>
                                        <div class="select-content">
                                            <form >
                                                <label for="adresse">Adresse :*</label>
                                                <input type="text" id="adresse" name="adresse" value="P32 457" readonly><br>
                                    
                                                <label for="">Telephone:</label>
                                                <input type="tel" id="telephone" name="telephone" value="123456789" readonly><br>
                                    
                                                <label for="email">Email:</label>
                                                <input type="email" id="email" name="email" value="Seynabou" readonly><br>
                                    
                                                <label for="email_inst">Email Instistutionnel :</label>
                                                <input type="email" id="email_inst" name="email_inst" value="Diallo" readonly><br>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="select">
                                        <div class="select-entete">
                                            <span>Etat Civil</span>
                                            <i class="fas fa-caret-down"></i>
                                        </div>
                                        <div class="select-content">
                                            <form >
                                                <label for="prenom_parent">Prenom(s) parent :*</label>
                                                <input type="text" id="prenom_parent" name="prenom_parent" value="P32 457" readonly><br>

                                                <label for="nom_parent">nom parent :*</label>
                                                <input type="text" id="nom_parent" name="nom_parent" value="P32 457" readonly><br>

                                                <label for="adresse_parent">Adresse parent: </label>
                                                <input type="text" id="adresse_parent" name="adresse_parent" value="P32 457" readonly><br>

                                                <label for="telephone_parent">Telephone parent: </label>
                                                <input type="tel" id="telephone_parent" name="telephone_parent" value="123456789" readonly><br>
                                                
                                                <label for="email_parent">Email parent:</label>
                                                <input type="email" id="email_parent" name="email_parent" value="Seynabou" readonly><br>
                                
                                            </form>
                                        </div>
                                    </div>
                                    <div class="select">
                                        <div class="select-entete">
                                            <span>Etat Civil</span>
                                            <i class="fas fa-caret-down"></i>
                                        </div>
                                        <div class="select-content">
                                            <label for="boursier">Boursier : </label>
                                                <input type="text" id="boursier" name="boursier" value="P32 457" readonly><br>

                                                <label for="ordinateur">Ordinateur personnel :</label>
                                                <input type="text" id="ordinateur" name="ordinateur" value="P32 457" readonly><br>

                                                <label for="handicap">souffrez vous d'un handicap ? :</label>
                                                <input type="text" id="handicap" name="handicap" value="P32 457" readonly><br>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn">
                                    <button>Enregistrer</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-content" style="display: none;">
                            <span>formation anterieur</span>
                            <table>
                                <tr>
                                    <th>UFR</th>
                                    <th>Filiere</th>
                                    <th>Niveau</th>
                                    <th>Annee academique</th>
                                </tr>
                            </table>
                        </div>
                   </div>
                </div>
                <div class="droite-milieu">
                    <div class="first-line">
                        <i class="fas fa-hourglass"></i>
                        <span>Etapes</span>
                    </div>
                    <div class="steps">
                        <div class="step">
                            <div class="circle step-mark"></div>
                            <span>Démarrage</span>
                        </div>
                        <div class="step">
                            <div class="circle step-mark"></div>
                            <span>Formation</span>
                        </div>
                        <div class="step">
                            <div class="circle step-mark"></div>
                            <span>Frais d'inscription</span>
                        </div>
                        <div class="step">
                            <div class="circle step-mark"></div>
                            <span>Bibliotheque</span>
                        </div>
                        <div class="step">
                            <div class="circle step-mark"></div>
                            <span>Visite Médical</span>
                        </div>
                        <div class="step">
                            <div class="circle"></div>
                            <span>Carte Etudiant</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                Copyright &copy; <strong>CCOS</strong> | 2024
            </div>
        </div>
    </div>
    <script src="../js/page.js"></script>
</body>
</html>