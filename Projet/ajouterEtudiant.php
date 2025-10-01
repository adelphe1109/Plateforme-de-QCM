<?php
    include "connexionDB.php" ;

    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["photo"])) {
        $matricule = $_POST["matricule"];
        $target_dir = "uploads/";
        $photo_name = $matricule . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo_name;
        $photo_path = "";
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $sexe = $_POST["sexe"];
        $email = $_POST["email"];
        $user = $_POST["username"];
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $filiere = $_POST["filiere"];
        $niveau = $_POST["niveau"];
        $as = $_POST["as"];

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo_path = $target_file;
        }

        $sql = "INSERT INTO etudiants (Matricule, Photo, Nom, Prénoms, Sexe, Email, Username, Mot_de_passe, Id_fil, Id_niveau, Id_as) VALUES (?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "sssssssssss", $matricule, $photo_path, $nom, $prenom, $sexe, $email, $user, $password, $filiere, $niveau, $as);

        if(mysqli_stmt_execute($stmt)) {?>
            <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Inscription réussie</title>
            <style>
                body {
                    background-color: #083d28;
                    color: #ffffff;
                    font-family: Arial, sans-serif;
                    text-align: center;
                    padding: 50px;
                }
                .success-message {
                    background: #116949;
                    padding: 30px;
                    border-radius: 15px;
                    display: inline-block;
                    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.4);
                }
                h2 {
                    margin-bottom: 20px;
                    color: #00ff88;
                }
                a {
                    display: inline-block;
                    margin-top: 15px;
                    text-decoration: none;
                    background: #0e5c3f;
                    padding: 10px 20px;
                    border-radius: 8px;
                    color: #00ff88;
                    font-weight: bold;
                    transition: background 0.3s, transform 0.3s;
                }
                a:hover {
                    background: #148c64;
                    transform: scale(1.05);
                }
            </style>
        </head>
        <body>

            <div class="success-message">
                <h2>✅ Inscription réussie !</h2>
                <a href="espaceEnseignant.php">Espace Enseignant</a>
            </div>

        </body>
        </html>
        <?php } else {
            echo "<div style='
            background-color: #8b0000;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin: 50px auto;
            width: 50%;
            font-family: Arial, sans-serif;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            '>❌ Erreur lors de l'inscription !</div>";
        }
    }
?>