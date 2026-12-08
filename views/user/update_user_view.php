<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier un utilisateur</h1>

        <?php if (!$user): ?>
            <div class="message error">Utilisateur introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php elseif ($mode == "doublon"): ?>
                <div class="message error">Ce nom d'utilisateur est déjà pris par un autre compte.</div>
            <?php elseif ($mode == "invalide"): ?>
                <div class="message error">Champs invalides (si renseigné, le mot de passe doit contenir au moins <?= (int) CONFIG["MIN_PASSWORD_LENGTH"] ?> caractères).</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required />

                <label for="password">Nouveau mot de passe (laisser vide pour conserver l'actuel)</label>
                <input type="password" id="password" name="password" />

                <label for="role_id">Rôle</label>
                <select id="role_id" name="role_id" required>
                    <?php
                    while ($ligne = $resultats->fetch()) {
                        if ((int) $ligne->id === (int) $user['role_id']) {
                            $selected = " selected";
                        } else {
                            $selected = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne->id) . "'" . $selected . ">" . htmlspecialchars($ligne->name) . "</option>";
                    }
                    ?>
                </select>

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadUserController.php" class="back-link">&larr; Retour à la liste des utilisateurs</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
