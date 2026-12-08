<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des rôles</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Liste des rôles</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreateRoleController.php" class="btn">+ Ajouter un rôle</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom du rôle</th>
                <?php if ($is_admin): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($roles)): ?>
                <?php
                if ($is_admin) {
                    $colspan = 3;
                } else {
                    $colspan = 2;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucun rôle trouvé dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($roles as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['id_role']) ?></td>
                        <td><strong><?= htmlspecialchars($r['nom_role']) ?></strong></td>
                        <?php if ($is_admin): ?>
                            <td>
                                <a class="action" href="UpdateRoleController.php?id=<?= $r['id_role'] ?>">Modifier</a>
                                <a class="action delete" href="DeleteRoleController.php?id=<?= $r['id_role'] ?>" onclick="return confirm('Confirmer la suppression de ce rôle ?');">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
