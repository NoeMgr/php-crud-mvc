<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter une nouvelle personne</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Enregistrement effectué avec succès !</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="nom_pers">Nom</label>
            <input type="text" id="nom_pers" name="nom_pers" required />

            <label for="prenom_pers">Prénom</label>
            <input type="text" id="prenom_pers" name="prenom_pers" required />

            <input type="submit" value="Ajouter la personne" />
        </form>

        <p><a href="ReadPersonController.php" class="back-link">&larr; Retour à la liste des personnes</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
