<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Connexion</h1>

    <?php if ($mode == "connecte"): ?>
        <div class="message">
            Connexion réussie ! Bienvenue <strong><?= htmlspecialchars($session_username) ?></strong>
            (rôle : <strong><?= htmlspecialchars($session_role) ?></strong>).
        </div>
        <p><a href="../../index.php" class="btn">Accéder à l'accueil</a></p>

    <?php elseif ($is_logged_in): ?>
        <div class="message">
            Vous êtes déjà connecté en tant que <strong><?= htmlspecialchars($session_username) ?></strong>
            (rôle : <strong><?= htmlspecialchars($session_role) ?></strong>).
        </div>
        <p>
            <a href="../../index.php" class="btn">Retour à l'accueil</a>
            <a href="LogoutController.php" class="action delete">Se déconnecter</a>
        </p>

    <?php else: ?>

        <?php if ($mode == "erreur"): ?>
            <div class="message error">Nom d'utilisateur ou mot de passe incorrect.</div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required />

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required />

            <input type="submit" value="Se connecter" />
        </form>

        <p><a href="RegisterController.php" class="back-link">Pas encore de compte ? S'inscrire</a></p>

    <?php endif; ?>

</body>
</html>
