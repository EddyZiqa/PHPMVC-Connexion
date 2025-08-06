<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Utilisateur</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/register_validation.js" defer></script>
</head>
<body>
    <h1>Ajouter un Utilisateur</h1>
    <form id="registerForm" action="../controllers/UserController.php?action=register" method="POST" autocomplete="off">
        <label for="username">Utilisateur :</label>
        <input type="text" id="username" name="username" required value="<?php if(isset($username)) echo htmlspecialchars($username); ?>">
        <span class="error" id="usernameError">
            <?php if (!empty($errors['username'])) { echo $errors['username']; } ?>
        </span><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        <span class="error" id="passwordError">
            <?php if (!empty($errors['password'])) { echo $errors['password']; } ?>
        </span><br>

        <label for="email">Email :</label>
        <input type="text" id="email" name="email" required autocomplete="off" value="<?php if(isset($email)) echo htmlspecialchars($email); ?>">
        <span class="error" id="emailError">
            <?php if (!empty($errors['email'])) { echo $errors['email']; } ?>
        </span><br>

        <label for="fonction">Fonction :</label>
        <input type="text" id="fonction" name="fonction" required value="<?php if(isset($fonction)) echo htmlspecialchars($fonction); ?>">
        <span class="error" id="fonctionError">
            <?php if (!empty($errors['fonction'])) { echo $errors['fonction']; } ?>
        </span><br>

        <button type="submit">Enregistrer</button>
        <button type="button" onclick="window.location.href='../index.php'">Annuler</button>
        <br>
        <a href="../index.php">Retour à l'accueil</a>
    </form>
</body>
</html>
