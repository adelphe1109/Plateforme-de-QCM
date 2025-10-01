<html>
    <head>
        <meta charset="UTF-8">
        <title>Inscription</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <div class="wrapper">
            <form action="traitementInscriptionEnseignant.php" method="POST" class="frm">
                <fieldset>
                    <legend align="center">Inscription</legend>

                    <div class="input-box">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email">
                    </div>

                    <div class="input-box">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username">
                    </div>

                    <div class="input-box">
                        <label for="password">Password</label>
                        <input type="text" id="password" name="password">
                    </div>

                    <div class="button">
                        <input type="submit" value="S'inscrire" name="submit">
                    </div>
                </fieldset>
            </form>
        </div>
    </body>
</html>