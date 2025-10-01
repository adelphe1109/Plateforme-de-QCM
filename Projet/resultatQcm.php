<?php
    session_start();
    include 'connexionDB.php';

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    $etudiant_id = $_SESSION["user_id"];
    $qcm_id = $_GET["qcm_id"];

    // Récupérer les résultats de l’étudiant
    $sql = "SELECT q.Question, r.Reponse, r.EstCorrect 
            FROM resultats res
            JOIN questions q ON res.Id_question = q.Id_question
            JOIN reponses r ON res.Id_reponse = r.Id_reponse
            WHERE res.Id_etudiant = ? AND res.Id_qcms = ?";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $etudiant_id, $qcm_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Calcul du score
    $score = 0;
    $total_questions = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Résultat du QCM</title>
        <style>
            body {
            font-family: 'Arial', sans-serif;
            background: #083d28; /* Fond vert foncé */
            margin: 0;
            padding: 20px;
            text-align: center;
            color: #ffffff;
        }

        h2, h3 {
            margin-top: 20px;
            color: #f0f0f0;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background: #116949;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: #0e5c3f;
            color: #ffffff;
            font-size: 18px;
        }

        tr:nth-child(even) {
            background-color: #148c64;
        }

        tr:nth-child(odd) {
            background-color: #116949;
        }

        .correct {
            color: #00ff88;
            font-weight: bold;
        }

        .incorrect {
            color: #ff4c4c;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            color: #00ff88;
            font-weight: bold;
            background: #0e5c3f;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s, transform 0.3s;
        }

        a:hover {
            background: #148c64;
            transform: scale(1.05);
        }
        </style>
    </head>
    <body>

        <h2>Résultats du QCM</h2>
        <table border="1" width="60%" align="center">
            <tr>
                <th>Question</th>
                <th>Votre réponse</th>
                <th>Résultat</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row["Question"]) ?></td>
                    <td><?= htmlspecialchars($row["Reponse"]) ?></td>
                    <td class="<?= $row["EstCorrect"] ? 'correct' : 'incorrect' ?>">
                        <?= $row["EstCorrect"] ? "✔ Correct" : "❌ Incorrect" ?>
                    </td>
                </tr>
                <?php if ($row["EstCorrect"]) $score++; ?>
            <?php endwhile; ?>

        </table>

        <h3>Score final : <?= $score ?> / <?= $total_questions ?></h3>
        <a href="listeQCMsEtudiants.php">🔙 Retour aux QCMs</a>

    </body>
</html>
