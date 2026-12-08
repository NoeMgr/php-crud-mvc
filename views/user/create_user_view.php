<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter un nouvel utilisateur</h1>

        <?php if ($mode == "ajout"): ?>
            <div class="message">Utilisateur enregistré avec succès !</div>
        <?php elseif ($mode == "doublon"): ?>
            <div class="message error">Ce nom d'utilisateur existe déjà.</div>
        <?php elseif ($mode == "invalide"): ?>
            <div class="message error">Champs invalides (mot de passe d'au moins <?= (int) CONFIG["MIN_PASSWORD_LENGTH"] ?> caractères requis).</div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required />

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required />

            <label for="role_id">Rôle</label>
            <select id="role_id" name="role_id" required>
                <?php
                while ($ligne = $resultats->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne->id) . "'>" . htmlspecialchars($ligne->name) . "</option>";
                }
                ?>
            </select>

            <input type="submit" value="Ajouter l'utilisateur" />
        </form>

        <p><a href="ReadUserController.php" class="back-link">&larr; Retour à la liste des utilisateurs</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
