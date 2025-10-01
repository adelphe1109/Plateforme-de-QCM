<?php
session_start();
require 'connexionDB.php';

// Récupérer tous les QCM créés
$sql_qcm = "SELECT * FROM qcms";
$result_qcm = mysqli_query($conn, $sql_qcm);

?>

<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
    background-color: #0f3d2e;
    font-family: 'Segoe UI', sans-serif;
    color: #e0f2e9;
    margin: 0;
    padding: 40px;
}

a {
    text-decoration: none;
    font-size: 2em;
    color: #10b981;
    margin-left: 30px;
}

a:hover {
    color: #34d399;
}

h2, h3 {
    text-align: center;
    color: #10b981;
    margin-bottom: 20px;
}

form {
    background-color: #134e3a;
    padding: 20px;
    border-radius: 10px;
    width: fit-content;
    margin: auto;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

label, select, button {
    font-size: 16px;
    margin: 5px;
}

select, button {
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    background-color: #166534;
    color: #fff;
}

button:hover {
    background-color: #15803d;
    cursor: pointer;
}

table {
    width: 80%;
    margin: 30px auto;
    border-collapse: collapse;
    background-color: #134e3a;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    border-radius: 10px;
    overflow: hidden;
    text-align: center;
}

th, td {
    padding: 15px;
    border-bottom: 1px solid #2f855a;
}

th {
    background-color: #166534;
    color: white;
    font-size: 18px;
}

tr:nth-child(even) {
    background-color: #1e6e40;
}

tr:hover {
    background-color: #15803d;
}

img {
    border-radius: 50%;
}

    </style>
</head>
<body>
<header>
    <a href="espaceEnseignant.php">Espace Enseignant</a>
</header>
<h2 align="center">Résultats des QCM</h2>

<div align="center">
<form method="GET" action="">
    <label for="qcm_id">Choisir un QCM :</label>
    <select name="qcm_id" required>
        <?php while($qcm = mysqli_fetch_assoc($result_qcm)) { ?>
            <option value="<?= $qcm['Id_qcms'] ?>"><?= htmlspecialchars($qcm['Titre']) ?></option>
        <?php } ?>
    </select>
    <button type="submit">Voir les résultats</button>
</form>
</div>

<?php
if (isset($_GET['qcm_id'])) {
    $qcm_id = $_GET['qcm_id'];

    // Récupérer les résultats des étudiants
    $sql = "SELECT e.Nom, e.Prénoms, e.Photo, 
                   COUNT(r.Id_qcms) AS total_questions,
                   SUM(r.est_correct) AS score
            FROM resultats r
            JOIN usersetudiants u ON r.Id_etudiant = u.Id
            JOIN etudiants e ON u.Username = e.Username
            WHERE r.Id_qcms = ?
            GROUP BY e.Username, e.Nom, e.Prénoms, e.Photo";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $qcm_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
?>

<h3 align="center">Liste des résultats :</h3>

<table border="1" cellpadding="5" align="center" width="80%">
    <tr>
        <th>Photo</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Score</th>
        <th>Total questions</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><img src="<?= htmlspecialchars($row['Photo']) ?>" width="50" height="50"></td>
            <td><?= htmlspecialchars($row['Nom']) ?></td>
            <td><?= htmlspecialchars($row['Prénoms']) ?></td>
            <td><?= $row['score'] ?></td>
            <td><?= $row['total_questions'] ?></td>
        </tr>
    <?php } ?>
</table>
</body>
</html>

<?php } ?>
