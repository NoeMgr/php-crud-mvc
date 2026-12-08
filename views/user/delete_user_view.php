<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'un utilisateur</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'un utilisateur</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Utilisateur supprimé avec succès !</div>
        <?php elseif ($mode == "erreur_soi_meme"): ?>
            <div class="message error">Action impossible : vous ne pouvez pas supprimer votre propre compte actif.</div>
        <?php else: ?>
            <div class="message error">Identifiant d'utilisateur manquant ou invalide.</div>
        <?php endif; ?>

        <p><a href="ReadUserController.php" class="back-link">&larr; Retour à la liste des utilisateurs</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
