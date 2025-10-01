<?php
    session_start();
    include "connexionDB.php";

    $sql = "SELECT Matricule,Photo, Nom, Prénoms, Sexe, Email, Username, Id_fil, Id_niveau FROM etudiants";
    $result = mysqli_query($conn, $sql);
?>

<html>
    <head>
        <meta charset="UTF-8">
        <title>Liste des Etudiants</title>
        <style>
            body {
    background-color: #0f3d2e;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

h1 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 40px;
}

table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    background-color: #134e3a;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px 15px;
    text-align: center;
}

th {
    background-color: #166534;
    color: #e0f2e9;
    font-size: 15px;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background-color: #14532d;
}

tr:hover {
    background-color: #1e6e40;
    transition: background-color 0.3s ease;
}

img {
    border-radius: 50%;
    border: 2px solid #e0f2e9;
}

/* Boutons (Modifier / Supprimer) */
td:last-child,
td:nth-last-child(2) {
    display: flex;
    justify-content: center;
    gap: 10px;
}

td a button {
    padding: 6px 12px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

td a button:hover {
    transform: scale(1.05);
}

td a .modifier {
    background-color: #e0f2e9;
    color: #0f3d2e;
}

td a .supprimer {
    background-color: #dc2626;
    color: #ffffff;
}

        </style>
    </head>

    <body>
        <header>
            <a href="espaceEnseignant.php">Espace Enseignant</a>
        </header>
        <h1>Liste des Etudiants</h1>
        <table border="1" align="center">
            <tr>
                <th>Matricule</th>
                <th>Photo</th>
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Sexe</th>
                <th>Email</th>
                <th>Username</th>
                <th>Filière</th>
                <th>Niveau</th>
                <th>Actions</th>
            </tr>
            <?php while($row=mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row["Matricule"]) ?></td>
                    <td><img src="<?= htmlspecialchars($row["Photo"]) ?>" width="50" height="50" style="border-radius: 50%;" alt="Photo"></td>
                    <td><?= htmlspecialchars($row["Nom"]) ?></td>
                    <td><?= htmlspecialchars($row["Prénoms"]) ?></td>
                    <td><?= htmlspecialchars($row["Sexe"]) ?></td>
                    <td><?= htmlspecialchars($row["Email"]) ?></td>
                    <td><?= htmlspecialchars($row["Username"]) ?></td>
                    <td><?= htmlspecialchars($row["Id_fil"]) ?></td>
                    <td><?= htmlspecialchars($row["Id_niveau"]) ?></td>
                    <td><a href="modifierEtudiant.php?id=<?= $row['Matricule'] ?>"><button class="modifier">Modifier</button></a></td>
                    <td><a href="supprimerEtudiant.php?id=<?= $row['Matricule'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');"><button class="supprimer">Supprimer</button></a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </body>
</html>