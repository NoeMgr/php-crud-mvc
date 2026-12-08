<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une catégorie</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter une nouvelle catégorie</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Enregistrement effectué avec succès !</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="nom_categ">Nom de la catégorie</label>
            <input type="text" id="nom_categ" name="nom_categ" required />

            <input type="submit" value="Ajouter la catégorie" />
        </form>

        <p><a href="ReadCategoryController.php" class="back-link">&larr; Retour à la liste des catégories</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
