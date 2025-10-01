<?php  
    include "connexionDB.php";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $titre = trim($_POST["titre"]);
        $description = trim($_POST["description"]);

        $sql = "INSERT INTO qcms (Titre, Description) VALUES (?,?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param( $stmt,"ss", $titre, $description);

        if(mysqli_stmt_execute($stmt)) {
            header("Location: listeQcms.php");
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
            '>❌ Erreur lors de la création du QCM!</div>";
        }
    }
?>