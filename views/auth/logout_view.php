<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Déconnexion</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Déconnexion</h1>

    <?php if ($mode == "deconnecte"): ?>
        <div class="message">Vous êtes maintenant déconnecté.</div>
    <?php endif; ?>

    <p>
        <a href="LoginController.php" class="btn">Se reconnecter</a>
        <a href="../../index.php" class="back-link">&larr; Retour à l'accueil</a>
    </p>

</body>
</html>
