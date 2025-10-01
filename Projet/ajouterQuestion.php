<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une question</title>
    <style>
        body {
    background-color: #0f3d2e;
    font-family: 'Segoe UI', sans-serif;
    color: #e0f2e9;
    margin: 0;
    padding: 40px;
}

header a {
    text-decoration: none;
    font-size: 1.5em;
    color: #10b981;
    margin-left: 30px;
}

header a:hover {
    color: #34d399;
}

h2 {
    text-align: center;
    color: #10b981;
    margin-bottom: 30px;
}

.frm {
    width: 50%;
    margin: auto;
    background-color: #134e3a;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

.input input[type="text"] {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    margin-bottom: 20px;
    background-color: #1e6e40;
    color: #ffffff;
}

.input input::placeholder {
    color: #cbd5e0;
}

.bttn {
    text-align: center;
}

.bttn button {
    background-color: #10b981;
    color: white;
    padding: 10px 25px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.bttn button:hover {
    background-color: #059669;
}

    </style>
</head>
<body>
    <header>
        <a href="espaceEnseignant.php">⬅ Retour Espace Enseignant</a>
    </header>

    <h2 align="center">➕ Ajouter une question au QCM</h2>

    <div class="frm">
        <form action="traitementQuestion.php" method="POST">
            <input type="hidden" name="qcm_id" value="<?= $_GET['qcm_id'] ?>">

            <div class="input">
                <input type="text" name="question" placeholder="Écrire votre question ici..." required>
            </div>

            <div class="bttn">
                <button type="submit">Ajouter Question</button>
            </div>
        </form>
    </div>
</body>
</html>
