<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des catégories</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Liste des catégories</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreateCategoryController.php" class="btn">+ Ajouter une catégorie</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom de la catégorie</th>
                <?php if ($is_admin): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <?php
                if ($is_admin) {
                    $colspan = 3;
                } else {
                    $colspan = 2;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucune catégorie trouvée dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['id_categ']) ?></td>
                        <td><strong><?= htmlspecialchars($c['nom_categ']) ?></strong></td>
                        <?php if ($is_admin): ?>
                            <td>
                                <a class="action" href="UpdateCategoryController.php?id=<?= $c['id_categ'] ?>">Modifier</a>
                                <a class="action delete" href="DeleteCategoryController.php?id=<?= $c['id_categ'] ?>" onclick="return confirm('Confirmer la suppression de cette catégorie ?');">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
