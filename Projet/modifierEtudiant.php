<?php
require 'connexionDB.php';

if (isset($_GET['id'])) {
    $matricule = $_GET['id'];

    $sql = "SELECT * FROM etudiants WHERE Matricule = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matricule);
    $stmt->execute();
    $result = $stmt->get_result();
    $etudiant = $result->fetch_assoc();

    if (!$etudiant) {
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
            '>❌ Etudiant introuvable!</div>";
    }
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
            '>❌ Aucun étudiant!</div>";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['Nom'];
    $prenoms = $_POST['Prénoms'];
    $sexe = $_POST['Sexe'];
    $email = $_POST['Email'];
    $username = $_POST['Username'];
    $id_fil = $_POST['Id_fil'];
    $id_niveau = $_POST['Id_niveau'];

    $sqlUpdate = "UPDATE etudiants 
                  SET Nom=?, Prénoms=?, Sexe=?, Email=?, Username=?, Id_fil=?, Id_niveau=? 
                  WHERE Matricule=?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("ssssssss", $nom, $prenoms, $sexe, $email, $username, $id_fil, $id_niveau, $matricule);

    if ($stmtUpdate->execute()) {
        header("Location: listeEtudiants.php");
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
            '>❌ Erreur lors de la modification!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant</title>
    <style>
        body {
            background-color: #003300;
            font-family: Arial, sans-serif;
            color: white;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin-top: 30px;
        }
        .form-container {
            background-color: #004d00;
            max-width: 500px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.4);
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
        }
        button {
            background-color: #009900;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }
        button:hover {
            background-color: #00cc00;
        }
        .annuler {
            background-color: #cc0000;
        }
        .annuler:hover {
            background-color: #ff0000;
        }
        .button-group {
            text-align: center;
        }
    </style>
</head>
<body>

<h1>Modifier Étudiant</h1>

<div class="form-container">
    <form method="POST">
        <label for="Nom">Nom :</label>
        <input type="text" id="Nom" name="Nom" value="<?= htmlspecialchars($etudiant['Nom']) ?>" required>

        <label for="Prénoms">Prénoms :</label>
        <input type="text" id="Prénoms" name="Prénoms" value="<?= htmlspecialchars($etudiant['Prénoms']) ?>" required>

        <label for="Sexe">Sexe :</label>
        <select id="Sexe" name="Sexe" required>
            <option value="Masculin" <?= $etudiant['Sexe'] == 'Masculin' ? 'selected' : '' ?>>Masculin</option>
            <option value="Féminin" <?= $etudiant['Sexe'] == 'Féminin' ? 'selected' : '' ?>>Féminin</option>
        </select>

        <label for="Email">Email :</label>
        <input type="email" id="Email" name="Email" value="<?= htmlspecialchars($etudiant['Email']) ?>" required>

        <label for="Username">Username :</label>
        <input type="text" id="Username" name="Username" value="<?= htmlspecialchars($etudiant['Username']) ?>" required>

        <label for="Id_fil">Filière :</label>
        <input type="text" id="Id_fil" name="Id_fil" value="<?= htmlspecialchars($etudiant['Id_fil']) ?>" required>

        <label for="Id_niveau">Niveau :</label>
        <input type="text" id="Id_niveau" name="Id_niveau" value="<?= htmlspecialchars($etudiant['Id_niveau']) ?>" required>

        <div class="button-group">
            <button type="submit">Enregistrer</button>
            <a href="listeEtudiants.php"><button type="button" class="annuler">Annuler</button></a>
        </div>
    </form>
</div>

</body>
</html>
