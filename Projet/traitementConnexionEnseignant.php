<?php
    session_start();
    include "connexionDB.php";

    if (isset($_POST["connexion"])) {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

    
        $sql = "SELECT Id, Email, Username, Mp FROM usersenseignants WHERE email=?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["Mp"])) {
            $_SESSION["user_id"] = $user["Id"];
            $_SESSION["nom"] = $user["Username"];

            header("Location: espaceEnseignant.php");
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
            '>❌ Email ou mot de passe incorrect!</div>";
        }
    }
?>