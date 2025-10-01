<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Réponse</title>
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

.container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.input1 {
    width: 70%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    background-color: #1e6e40;
    color: #ffffff;
}

.input1::placeholder {
    color: #cbd5e0;
}

.input2 {
    color: #ffffff;
    font-size: 16px;
}

.bttn1 {
    text-align: center;
}

.bttn1 button {
    background-color: #10b981;
    color: white;
    padding: 10px 25px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.bttn1 button:hover {
    background-color: #059669;
}

.bttn2 {
    text-align: center;
    margin-top: 25px;
}

.retour-btn {
    background-color: #10b981;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.retour-btn:hover {
    background-color: #059669;
}

    </style>
</head>
<body>
    <h2 align="center">📝 Ajouter une réponse</h2>

    <div class="frm">
        <form action="traitementReponses.php" method="POST">
            <input type="hidden" name="qcm_id" value="<?= $_GET["qcm_id"]?>">
            <input type="hidden" name="question_id" value="<?= $_GET['question_id'] ?>">

            <div class="container">
                <input type="text" name="reponse" placeholder="Réponse" class="input1" required>
                <label class="input2">
                    <input type="checkbox" name="est_correct"> Bonne réponse
                </label>
            </div>

            <div class="bttn1">
                <button type="submit">Ajouter Réponse</button>
            </div>
        </form>
    </div>

    <div class="bttn2">
        <a href="ajouterQuestion.php?qcm_id=<?= $_GET["qcm_id"]?>" class="retour-btn">➕ Ajouter une autre question</a>
    </div>
</body>
</html>
