<?php 
    require "connexionDB.php";

    if(isset($_GET["id"])){
        $matricule = $_GET["id"];

        $sql = "DELETE FROM etudiants WHERE Matricule = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt,"s",$matricule);

        if(mysqli_stmt_execute($stmt)){ ?>
            <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Suppression réussie</title>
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
                <h2>✅ Suppression réussie !</h2>
                <a href="listeEtudiants.php">🔑 Liste des Etudiants</a>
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
            '>❌ Suppression échouée!</div>";
        }
    }
?>