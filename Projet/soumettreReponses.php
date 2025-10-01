<?php
    session_start();
    include 'connexionDB.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["user_id"])) {
        $etudiant_id = $_SESSION["user_id"];
        $qcm_id = $_POST["qcm_id"];
        $reponses = $_POST["reponses"];

        foreach ($reponses as $question_id => $reponse_id) {
            // Vérifier si la réponse est correcte
            $sql = "SELECT EstCorrect FROM reponses WHERE Id_reponse = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $reponse_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $reponse = mysqli_fetch_assoc($result);
            $est_correct = $reponse["EstCorrect"];

            // Enregistrer la réponse
            $sql_insert = "INSERT INTO resultats (Id_etudiant, Id_qcms, Id_question, Id_reponse, est_correct) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "iiiii", $etudiant_id, $qcm_id, $question_id, $reponse_id, $est_correct);
            mysqli_stmt_execute($stmt_insert);
        }

        header("Location: resultatQcm.php?qcm_id=$qcm_id");
        exit;
    } else {
        echo "Erreur d'accès.";
    }
?>
