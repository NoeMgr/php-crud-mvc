<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la quantité</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_logged_in): ?>

        <h1>Modifier la quantité (article #<?= (int) $id ?>)</h1>

        <?php if ($mode == "introuvable"): ?>
            <div class="message error">Cet article n'est pas présent dans votre panier.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Quantité mise à jour avec succès !</div>
            <?php elseif ($mode == "erreur"): ?>
                <div class="message error">Veuillez saisir une quantité supérieure ou égale à 1.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="quantity">Quantité</label>
                <input type="number" id="quantity" name="quantity" min="1" value="<?= (int) $current_qty ?>" required />

                <input type="submit" value="Enregistrer la quantité" />
            </form>

        <?php endif; ?>

        <p><a href="ReadCartController.php" class="back-link">&larr; Retour à mon panier</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux utilisateurs connectés.</div>
    <?php endif; ?>

</body>
</html>
