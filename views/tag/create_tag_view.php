<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un tag</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter un nouveau tag</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Enregistrement effectué avec succès !</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="nom_tag">Nom du tag</label>
            <input type="text" id="nom_tag" name="nom_tag" required />

            <input type="submit" value="Ajouter le tag" />
        </form>

        <p><a href="ReadTagController.php" class="back-link">&larr; Retour à la liste des tags</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
