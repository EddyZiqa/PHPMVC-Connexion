<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Bienvenue, <?php echo htmlspecialchars($user['username']); ?> !</h1>
    <div class="user-info">
        <p><strong>Identifiant :</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email :</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Fonction :</strong> <?php echo htmlspecialchars($user['fonction']); ?></p>
    </div>
    <form method="post" action="logout.php">
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>
