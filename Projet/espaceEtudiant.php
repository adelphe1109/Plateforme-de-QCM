<?php
    session_start();
    if(!isset($_SESSION["user_id"])) {
        header("Location: loginEtudiant.php");
        exit;
    }
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Espace Etudiant</title>
        <style>
            /* Style général */
body {
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #0f3d2e, #1b5e3c);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #e0f2e9;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #14532d;
    padding: 20px 40px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

header h1 {
    margin: 0 auto;
    font-size: 28px;
}

/* Lien de déconnexion */
.link a {
    color: #e0f2e9;
    background-color: #0f3d2e;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.link a:hover {
    background-color: #1e6e40;
}

/* Main */
main {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Message de bienvenue */
main h2 {
    margin-top: 40px;
    font-size: 24px;
}

/* Bouton QCM */
.wrapper {
    margin-top: 30px;
}

.wrapper button {
    padding: 15px 30px;
    font-size: 18px;
    background-color: #e0f2e9;
    color: #0f3d2e;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: transform 0.3s ease, background-color 0.3s ease, color 0.3s ease;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.wrapper button:hover {
    background-color: #14532d;
    color: #e0f2e9;
    transform: scale(1.05);
}

        </style>
    </head>

    <body>
        <header>
            <div>
                <h1 align="center">ESPACE ETUDIANT</h1>
            </div>
            <div class="link">
                <a href="logOut.php">Log Out</a>
            </div>
        </header>
        <main>
            <h2 align="center">Bienvenue, <?php  echo htmlspecialchars($_SESSION["nom"]); ?> </h2>
            <div class="wrapper">
                <a href="listeQCMsEtudiants.php"><button>Voir la liste des QCMs</button></a>
            </div>
        </main>
    </body>
</html>