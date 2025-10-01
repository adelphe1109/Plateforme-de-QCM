<?php
    include 'connexionDB.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $qcm_id = $_POST["qcm_id"];
        $question = trim($_POST["question"]);

        $sql = "INSERT INTO questions (Id_qcms, Question) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $qcm_id, $question);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ajouterReponses.php?qcm_id=$qcm_id"."&question_id=" . mysqli_insert_id($conn));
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
