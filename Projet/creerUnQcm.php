<html>
    <head>
        <meta charset="UTF-8">
        <title>Créer un QCMs</title>
        <style>
            body {
    background-color: #0f3d2e;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #e0f2e9;
    margin: 0;
    padding: 40px;
}

form {
    max-width: 600px;
    margin: auto;
    background-color: #134e3a;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

fieldset {
    border: none;
}

legend {
    font-size: 24px;
    font-weight: bold;
    text-align: center;
    color: #ffffff;
    margin-bottom: 20px;
}

.input, .text {
    margin-bottom: 20px;
}

input[type="text"], textarea {
    width: 100%;
    padding: 12px 15px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    background-color: #1e6e40;
    color: #e0f2e9;
    outline: none;
    box-shadow: inset 0 0 5px rgba(0,0,0,0.3);
}

input[type="text"]::placeholder,
textarea::placeholder {
    color: #cbd5cb;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

.bttn {
    text-align: center;
}

button {
    background-color: #10b981;
    color: white;
    padding: 12px 25px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #059669;
}

        </style>
    </head>

    <body>
        <form action="traitementQcm.php" method="POST">
            <fieldset>
                <legend align="center">Créer un QCM</legend>
                <div class="input">
                    <input type="text" name="titre" placeholder="Titre du QCM" required>
                </div>
                <div class="text">
                    <textarea name="description" id="description" placeholder="Description"></textarea>
                </div>
                <div class="bttn">
                    <button type="submit">Créer un QCM</button>
                </div>
            </fieldset>
        </form>
    </body>
</html>