<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un rôle</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier un rôle</h1>

        <?php if (!$role): ?>
            <div class="message error">Rôle introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="nom_role">Nom du rôle</label>
                <input type="text" id="nom_role" name="nom_role" value="<?= htmlspecialchars($role['nom_role']) ?>" required />

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadRoleController.php" class="back-link">&larr; Retour à la liste des rôles</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
