<?php
require 'connexionDB.php';
$result = mysqli_query($conn, "SELECT * FROM qcms");
?>
<a href="espaceEnseignant.php" class="espaceEns">Espace Enseignant</a>
<h2 align="center">📋 Liste des QCMs</h2>
<table border="1" align="center" width="80%">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row["Id_qcms"] ?></td>
            <td><?= htmlspecialchars($row["Titre"]) ?></td>
            <td><?= htmlspecialchars($row["Description"]) ?></td>
            <td align="center">
                <a href="ajouterQuestion.php?qcm_id=<?= $row["Id_qcms"] ?>">📌 Ajouter Questions</a> |
                <a href="voirQcm.php?id=<?= $row["Id_qcms"] ?>">👀 Voir</a> |
                <a href="supprimerQcm.php?id=<?= $row["Id_qcms"] ?>" onclick="return confirm('Confirmer la suppression ?');">🗑️ Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<style>
    body {
    background-color: #0f3d2e;
    font-family: 'Segoe UI', sans-serif;
    color: #e0f2e9;
    margin: 0;
    padding: 40px;
}

h2 {
    text-align: center;
    color: #10b981;
    font-size: 28px;
    margin-bottom: 30px;
}

table {
    width: 80%;
    margin: auto;
    border-collapse: collapse;
    background-color: #134e3a;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #2f855a;
}

th {
    background-color: #166534;
    color: #ffffff;
    font-size: 18px;
}

tr:nth-child(even) {
    background-color: #1e6e40;
}

tr:hover {
    background-color: #15803d;
}

a {
    color: #10b981;
    text-decoration: none;
    font-weight: bold;
    margin: 0 5px;
}

a:hover {
    color: #34d399;
    text-decoration: underline;
}

</style>