<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'une participation</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Suppression d'une participation</h1>

        <?php if ($mode == "supprime"): ?>
            <div class="message">Participation supprimée avec succès !</div>
        <?php else: ?>
            <div class="message error">Identifiants de participation manquants ou invalides.</div>
        <?php endif; ?>

        <p><a href="ReadParticipationController.php" class="back-link">&larr; Retour à la liste des participations</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
