<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'un tag</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'un tag</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Tag supprimé avec succès !</div>
        <?php else: ?>
            <div class="message error">Identifiant de tag manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadTagController.php" class="back-link">&larr; Retour à la liste des tags</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
