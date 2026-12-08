<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Participations (Casting)</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Participations / Casting</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreateParticipationController.php" class="btn">+ Ajouter une participation</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Film</th>
                <th>Personne</th>
                <th>Rôle</th>
                <?php if ($is_admin): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($participations)): ?>
                <?php
                if ($is_admin) {
                    $colspan = 4;
                } else {
                    $colspan = 3;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucune participation trouvée dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($participations as $part): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($part['nom_produit']) ?></strong></td>
                        <td><?= htmlspecialchars($part['prenom_pers'] . ' ' . $part['nom_pers']) ?></td>
                        <td><?= htmlspecialchars($part['nom_role']) ?></td>
                        <?php if ($is_admin): ?>
                            <td>
                                <a class="action" href="UpdateParticipationController.php?id_prod=<?= $part['fk_produit'] ?>&amp;id_role=<?= $part['fk_role'] ?>&amp;id_pers=<?= $part['fk_pers'] ?>">Modifier</a>
                                <a class="action delete" href="DeleteParticipationController.php?id_prod=<?= $part['fk_produit'] ?>&amp;id_role=<?= $part['fk_role'] ?>&amp;id_pers=<?= $part['fk_pers'] ?>" onclick="return confirm('Confirmer la suppression de cette participation ?');">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
