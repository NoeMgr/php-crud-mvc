<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajout au panier</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_logged_in): ?>

        <h1>Ajout au panier</h1>

        <?php if ($mode == "ajout"): ?>
            <div class="message">
                Article ajouté à votre panier (quantité actuelle pour cet article : <strong><?= (int) $added_quantity ?></strong>).
            </div>
        <?php else: ?>
            <div class="message error">Identifiant de film manquant ou invalide.</div>
        <?php endif; ?>

        <p>
            <a href="ReadCartController.php" class="btn">Voir mon panier</a>
        </p>
        <p>
            <a href="../product/ReadProductController.php" class="back-link">&larr; Continuer sur la liste des films</a>
        </p>

    <?php else: ?>
        <div class="message error">Accès réservé aux utilisateurs connectés.</div>
    <?php endif; ?>

</body>
</html>
