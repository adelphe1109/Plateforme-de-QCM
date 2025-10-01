<html>
    <head>
        <meta charset="UTF-8">
        <title>Fiche d'ajout d'un étudiant</title>
        <link rel="stylesheet" href="ficheEtudiant.css">
    </head>

    <body>
        <header>
            <nav>
                <a href="espaceEnseignant.php">Espace enseignant</a>
            </nav>
        </header>
        <div class="wrapper">
            <form action="ajouterEtudiant.php" method="POST" class="frm" enctype="multipart/form-data">
                <fieldset class="conteneur">
                    <legend align="center">Fiche d'enregistrement</legend>

                    <div class="input-box">
                        <label for="matricule">Matricule</label>
                        <input type="text" id="matricule" name="matricule" required>
                    </div>

                    <div class="input-box">
                        <label for="photo">Photo</label>
                        <input type="file" id="photo" name="photo" accept="image/*" required>
                    </div>


                    <div class="input-box">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>

                    <div class="input-box">
                        <label for="prenom">Prénom(s)</label>
                        <input type="text" id="prenom" name="prenom" required>
                    </div>
                    
                    <div class="input-box">
                        <label for="sexe">Sexe</label>
                        <div class="sexes">
                            <input type="radio" id="sexe" name="sexe" value="Masculin" class="sexe">M<input type="radio" id="sexe" name="sexe" value="Féminin" class="sexe">F
                        </div>
                    </div>

                    <div class="input-box">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" required>
                    </div>

                    <div class="input-box">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="input-box">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="input-box">
                        <label for="filiere">Filière</label>
                        <select name="filiere" id="filiere">
                            <option value="AF">Actuariat-Finance</option>
                            <option value="BSBD">Bio-Statistique et Big Data</option>
                            <option value="DS">Data Science</option>
                            <option value="DSE">Data and Software Engineering</option>
                            <option value="ESBD">Economie, Statistique et Big Data</option>
                            <option value="SDRO">Sciences Décisionnelles et Recherche Opérationnelle</option>
                        </select>
                    </div>

                    <div class="input-box">
                        <label for="niveau">Niveau</label>
                        <select name="niveau" id="niveau">
                            <option value="1A">Première année</option>
                            <option value="2A">Deuxième année</option>
                            <option value="3A">Troisième année</option>
                        </select>
                    </div>

                    <div class="input-box">
                        <label for="as">Année Scolaire</label>
                        <select name="as" id="as" name="as">
                            <option value="1">2024-2025</option>
                            <option value="2">2023-2024</option>
                            <option value="3">2022-2023</option>
                        </select>
                    </div>
                </fieldset>
                <div class="buttons">
                    <input type="reset" value="Réinitialiser">
                    <input type="submit" name="submit" value="Ajouter">
                </div>
            </form>
        </div>
    </body>
</html>