<?php
require "connexionDB.php";

if (isset($_GET["id"])) {
    $qcm_id = $_GET["id"];

    // 1. Supprimer d'abord les réponses associées aux questions de ce QCM
    $sql = "DELETE FROM reponses WHERE Id_question IN (SELECT Id_question FROM questions WHERE Id_qcms = ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $qcm_id);
    mysqli_stmt_execute($stmt);

    // 2. Ensuite supprimer les questions associées au QCM
    $sql = "DELETE FROM questions WHERE Id_qcms = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $qcm_id);
    mysqli_stmt_execute($stmt);

    // 3. Enfin, supprimer le QCM lui-même
    $sql = "DELETE FROM qcms WHERE Id_qcms = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $qcm_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: listeQcms.php");
        exit();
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
        '>❌ Suppression échouée!</div>";
    }
}
?>