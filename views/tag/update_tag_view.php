<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un tag</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier un tag</h1>

        <?php if (!$tag): ?>
            <div class="message error">Tag introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="nom_tag">Nom du tag</label>
                <input type="text" id="nom_tag" name="nom_tag" value="<?= htmlspecialchars($tag['nom_tag']) ?>" required />

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadTagController.php" class="back-link">&larr; Retour à la liste des tags</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
