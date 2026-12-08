<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier une personne</h1>

        <?php if (!$person): ?>
            <div class="message error">Personne introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="nom_pers">Nom</label>
                <input type="text" id="nom_pers" name="nom_pers" value="<?= htmlspecialchars($person['nom_pers']) ?>" required />

                <label for="prenom_pers">Prénom</label>
                <input type="text" id="prenom_pers" name="prenom_pers" value="<?= htmlspecialchars($person['prenom_pers']) ?>" required />

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadPersonController.php" class="back-link">&larr; Retour à la liste des personnes</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
