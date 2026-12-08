<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Liste des personnes</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreatePersonController.php" class="btn">+ Ajouter une personne</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <?php if ($is_admin): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($persons)): ?>
                <?php
                if ($is_admin) {
                    $colspan = 4;
                } else {
                    $colspan = 3;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucune personne trouvée dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($persons as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id_pers']) ?></td>
                        <td><strong><?= htmlspecialchars($p['nom_pers']) ?></strong></td>
                        <td><?= htmlspecialchars($p['prenom_pers']) ?></td>
                        <?php if ($is_admin): ?>
                            <td>
                                <a class="action" href="UpdatePersonController.php?id=<?= $p['id_pers'] ?>">Modifier</a>
                                <a class="action delete" href="DeletePersonController.php?id=<?= $p['id_pers'] ?>" onclick="return confirm('Confirmer la suppression de cette personne ?');">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
