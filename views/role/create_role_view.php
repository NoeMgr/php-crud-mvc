<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un rôle</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter un nouveau rôle</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Enregistrement effectué avec succès !</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="nom_role">Nom du rôle</label>
            <input type="text" id="nom_role" name="nom_role" required />

            <input type="submit" value="Ajouter le rôle" />
        </form>

        <p><a href="ReadRoleController.php" class="back-link">&larr; Retour à la liste des rôles</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
