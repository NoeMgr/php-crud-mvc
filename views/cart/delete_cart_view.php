<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Mise à jour du panier</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_logged_in): ?>

        <h1>Mise à jour du panier</h1>

        <?php if ($mode == "vide"): ?>
            <div class="message">Votre panier a été entièrement vidé.</div>
        <?php elseif ($mode == "supprime"): ?>
            <div class="message">L'article a bien été retiré de votre panier.</div>
        <?php else: ?>
            <div class="message error">Article introuvable dans le panier ou paramètre invalide.</div>
        <?php endif; ?>

        <p><a href="ReadCartController.php" class="back-link">&larr; Retour à mon panier</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux utilisateurs connectés.</div>
    <?php endif; ?>

</body>
</html>
