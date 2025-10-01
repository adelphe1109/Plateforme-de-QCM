<?php
    session_start();
    include 'connexionDB.php';

    $etudiant_id = $_SESSION["user_id"];
    $qcm_id = $_GET["id"];
    
    // Vérifier si l'étudiant a déjà répondu
    $sql = "SELECT COUNT(*) as total FROM resultats WHERE Id_etudiant = ? AND Id_qcms= ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $etudiant_id, $qcm_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    
    if ($data["total"] > 0) { ?>
        
        <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Déjà Répondu</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #083d28;
                color: #ffffff;
                text-align: center;
                padding: 50px;
            }
            .message {
                background: #116949;
                padding: 30px;
                border-radius: 15px;
                display: inline-block;
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.4);
            }
            h3 {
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

        <div class="message">
            <h3>⚠️ Vous avez déjà répondu à ce QCM.</h3>
            <a href="resultatQcm.php?qcm_id=<?= $qcm_id ?>">🔍 Voir votre score</a>
        </div>

    </body>
    </html>
        
    <?php exit;
    }
    

    $qcm_id = $_GET['id'];
    $sql_qcm = "SELECT * FROM qcms WHERE Id_qcms = ?";
    $stmt_qcm = mysqli_prepare($conn, $sql_qcm);
    mysqli_stmt_bind_param($stmt_qcm, "i", $qcm_id);
    mysqli_stmt_execute($stmt_qcm);
    $result_qcm = mysqli_stmt_get_result($stmt_qcm);
    $qcm = mysqli_fetch_assoc($result_qcm);

    $sql_questions = "SELECT * FROM questions WHERE Id_qcms = ?";
    $stmt_questions = mysqli_prepare($conn, $sql_questions);
    mysqli_stmt_bind_param($stmt_questions, "i", $qcm_id);
    mysqli_stmt_execute($stmt_questions);
    $result_questions = mysqli_stmt_get_result($stmt_questions);
?>

<html>
    <h2 align="center"><?= htmlspecialchars($qcm["Titre"]) ?></h2>
    <p align="center"><?= htmlspecialchars($qcm["Description"]) ?></p>

    <form action="soumettreReponses.php" method="POST">
        <input type="hidden" name="qcm_id" value="<?= $qcm_id ?>">
        <?php while ($question = mysqli_fetch_assoc($result_questions)): ?>
            <p><strong><?= htmlspecialchars($question["Question"]) ?></strong></p>
            
            <?php
            $sql_reponses = "SELECT * FROM reponses WHERE Id_question = ?";
            $stmt_reponses = mysqli_prepare($conn, $sql_reponses);
            mysqli_stmt_bind_param($stmt_reponses, "i", $question["Id_question"]);
            mysqli_stmt_execute($stmt_reponses);
            $result_reponses = mysqli_stmt_get_result($stmt_reponses);
            ?>
            
            <?php while ($reponse = mysqli_fetch_assoc($result_reponses)): ?>
                <label>
                    <input type="radio" name="reponses[<?= $question["Id_question"] ?>]" value="<?= $reponse["Id_reponse"] ?>" required>
                    <?= htmlspecialchars($reponse["Reponse"]) ?>
                </label><br>
            <?php endwhile; ?>
        <?php endwhile; ?>
        <div class="bttn">
            <button type="submit">Soumettre</button>
        </div>
    </form>
</html>

<style>
/* Style général */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
}

h2 {
    text-align: center;
    color: #333;
    margin-top: 20px;
}

p {
    text-align: center;
    color: #555;
}

/* Formulaire */
form {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

input[type="radio"] {
    margin-right: 10px;
}

label {
    font-size: 1.1em;
    margin: 5px 0;
    display: block;
    color: #333;
}

.bttn {
    text-align: center;
    margin-top: 20px;
}

button {
    padding: 10px 20px;
    font-size: 1.2em;
    color: #fff;
    background-color: #007bff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #0056b3;
}

/* Centrer le formulaire et bouton */
input[type="hidden"] {
    display: none;
}



</style>