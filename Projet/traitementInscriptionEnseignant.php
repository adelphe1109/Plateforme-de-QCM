<?php
    if (isset($_POST["submit"])) {
        $email = $_POST["email"];
        $username = $_POST["username"];
        $password = $_POST["password"];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die ("<div style='
            background-color: #8b0000;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin: 50px auto;
            width: 50%;
            font-family: Arial, sans-serif;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        '>❌ Email invalide !</div>");
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        include "connexionDB.php";

        $query = "INSERT INTO usersenseignants(Email, Username, Mp) VALUES ('$email','$username', '$password_hash')";

        if (mysqli_query($conn, $query)) { ?>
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
                <a href="loginEnseignant.php">🔑 Se connecter</a>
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