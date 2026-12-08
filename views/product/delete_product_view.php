<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'un film</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'un film</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Film supprimé avec succès !</div>
        <?php else: ?>
            <div class="message error">Identifiant de film manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadProductController.php" class="back-link">&larr; Retour à la liste des films</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
