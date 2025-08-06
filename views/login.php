<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion MVC</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/login_validation.js" defer></script>
</head>
<body>
    <h1>Connexion MVC</h1>
    <div style="position: relative; max-width: 600px; margin: 0 auto;">
        <a href="register.php" style="position: absolute; right: 0; top: 0; color: #ff33cc; text-decoration: none; font-size: 1.1em; margin: 10px 20px 0 0; padding: 4px 10px;">Créer un compte</a>
        <form id="loginForm" action="../controllers/UserController.php?action=login" method="POST" autocomplete="off" style="margin-top: 30px;">
        <label for="username">Utilisateur :</label>
        <input type="text" id="username" name="username" required value="<?php if(isset($username)) echo htmlspecialchars($username); ?>">
        <span class="error" id="usernameError">
            <?php if (!empty($errors['username'])) echo $errors['username']; ?>
        </span><br>

        <label for="email">Email :</label>
        <input type="text" id="email" name="email" required autocomplete="off" value="<?php if(isset($email)) echo htmlspecialchars($email); ?>">
        <span class="error" id="emailError">
            <?php if (!empty($errors['email'])) echo $errors['email']; ?>
        </span><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        <span class="error" id="passwordError">
            <?php if (!empty($errors['password'])) echo $errors['password']; ?>
        </span><br>

        <button type="submit">Valider</button>
        <button type="button" onclick="window.location.href='../index.php'">Annuler</button>
        <br>
        <a href="../index.php">Retour à l'accueil</a>
        </form>
    </div>
</body>
</html>
