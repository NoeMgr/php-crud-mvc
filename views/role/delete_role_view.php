<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'un rôle</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'un rôle</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Rôle supprimé avec succès !</div>
        <?php else: ?>
            <div class="message error">Identifiant de rôle manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadRoleController.php" class="back-link">&larr; Retour à la liste des rôles</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
