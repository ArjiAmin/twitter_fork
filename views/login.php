<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My_meetic</title>
    <link rel="stylesheet" href="./views/public/style.css">
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>


    <script src="./views/index.js" defer></script>
</head>

<body>
    <div class="form-container">
        <!-- FORM CONNECTION -->
        <form action="views/home/home.php" method="GET" id="form1">
            <h2>Connection</h2>
            <div class="form-group">
                <label for="email1">Email</label>
                <input type="email" id="email1" name="email1" placeholder="Veuillez entrer votre Email">
            </div>
            <div class="form-group">
                <label for="password1">Mot-de-passe</label>
                <input type="password" id="password1" placeholder="Veuillez entrer votre mdp">
            </div>

            <button type="submit" id="submit1">Connection</button><br><br>
            <input id="inscription-button" type="button" value="Pas de compte? Inscrivez vous!">
            <br>
            <p class="p-erreur" id="form1-p"></p>
        </form>
    </div>


</body>

</html>