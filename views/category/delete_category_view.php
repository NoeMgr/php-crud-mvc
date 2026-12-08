<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'une catégorie</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'une catégorie</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Catégorie supprimée avec succès !</div>
        <?php elseif ($mode == "utilisee"): ?>
            <div class="message error">Impossible de supprimer cette catégorie car des films y sont encore rattachés.</div>
        <?php else: ?>
            <div class="message error">Identifiant de catégorie manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadCategoryController.php" class="back-link">&larr; Retour à la liste des catégories</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
