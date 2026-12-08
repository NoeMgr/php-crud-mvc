<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Inscription</h1>

    <?php if ($mode == "ajout"): ?>
        <div class="message">Compte créé avec succès (rôle attribué : utilisateur) ! Vous pouvez maintenant vous connecter.</div>
        <p><a href="LoginController.php" class="btn">Aller à la page de connexion</a></p>
    <?php else: ?>

        <?php if ($mode == "doublon"): ?>
            <div class="message error">Ce nom d'utilisateur est déjà utilisé. Veuillez en choisir un autre.</div>
        <?php elseif ($mode == "invalide"): ?>
            <div class="message error">Veuillez saisir un identifiant valide et un mot de passe d'au moins <?= (int) CONFIG["MIN_PASSWORD_LENGTH"] ?> caractères.</div>
        <?php elseif ($mode == "erreur"): ?>
            <div class="message error">Erreur : le rôle par défaut est introuvable en base de données.</div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required />

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required />

            <input type="submit" value="Créer mon compte" />
        </form>

        <p><a href="LoginController.php" class="back-link">Déjà inscrit ? Se connecter</a></p>

    <?php endif; ?>

</body>
</html>
