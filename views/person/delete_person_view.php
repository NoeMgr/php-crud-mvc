<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'une personne</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'une personne</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Personne supprimée avec succès !</div>
        <?php else: ?>
            <div class="message error">Identifiant de personne manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadPersonController.php" class="back-link">&larr; Retour à la liste des personnes</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
