<?php
    include 'connexionDB.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $qcm_id = $_POST["qcm_id"];
        $question_id = $_POST["question_id"];
        $reponse = trim($_POST["reponse"]);
        $est_correct = isset($_POST["est_correct"]) ? 1 : 0;

        $sql = "INSERT INTO reponses (Id_question, Reponse, EstCorrect) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isi", $question_id, $reponse, $est_correct);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ajouterReponses.php?qcm_id=".$qcm_id."&question_id=" . $question_id);
            exit;
        } else {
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
            '>❌ Erreur lors de l'ajout!</div>";
        }
    }
?>