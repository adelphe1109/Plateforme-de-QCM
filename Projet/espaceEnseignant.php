<?php
    session_start();
    if(!isset($_SESSION["user_id"])) {
        header("Location: loginEnseignant.php");
        exit;
    }
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Espace Enseignant</title>
        <link rel="stylesheet" href="espaceEnseignant.css">
    </head>

    <body>
        <header>
            <div>
                <h1>ESPACE ENSEIGNANT</h1>
            </div>
            <div class="link">
                <a href="logOut.php">Log Out</a>
            </div>
        </header>
        <main>
            <h2 align="center">Bienvenue, <?php  echo htmlspecialchars($_SESSION["nom"]); ?> </h2>
            <div class="wrapper">
                <a href="ficheAjoutEtudiant.php"><button>Ajouter un étudiant</button></a>
                <a href="listeEtudiants.php"><button>Voir la liste des élèves</button></a>
                <a href="creerUnQcm.php"><button>Créer un QCM</button></a>
                <a href="listeQcms.php"><button>Voir les  QCMs</button></a>
                <a href="voirResultats.php"><button>Consulter les résultats</button></a>
            </div>
        </main>
    </body>
</html>