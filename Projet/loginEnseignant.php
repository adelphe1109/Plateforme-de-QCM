<html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <div class="wrapper">
            <form action="traitementConnexionEnseignant.php" method="POST">
                <fieldset>

                    <legend align="center">Login</legend>

                    <div class="input-box">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email">
                    </div>

                    <div class="input-box">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password">
                    </div>

                    <div class="button">
                        <input type="submit" value="Connexion" name="connexion">
                    </div>

                    <div class="regiser-link">
                        <p>Pas de compte?<a href="inscriptionEnseignant.php">S'inscrire</a></p>
                    </div>
                </fieldset>
            </form>
        </div>
    </body>
</html>
