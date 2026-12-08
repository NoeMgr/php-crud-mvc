<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des tags</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Liste des tags</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreateTagController.php" class="btn">+ Ajouter un tag</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom du tag</th>
                <?php if ($is_admin): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tags)): ?>
                <?php
                if ($is_admin) {
                    $colspan = 3;
                } else {
                    $colspan = 2;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucun tag trouvé dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($tags as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id_tag']) ?></td>
                        <td><strong><?= htmlspecialchars($t['nom_tag']) ?></strong></td>
                        <?php if ($is_admin): ?>
                            <td>
                                <a class="action" href="UpdateTagController.php?id=<?= $t['id_tag'] ?>">Modifier</a>
                                <a class="action delete" href="DeleteTagController.php?id=<?= $t['id_tag'] ?>" onclick="return confirm('Confirmer la suppression de ce tag ?');">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
