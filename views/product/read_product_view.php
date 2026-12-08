<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des films</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <h1>Liste des films</h1>
    <?php if ($is_admin): ?>
        <p><a href="CreateProductController.php" class="btn">+ Ajouter un film</a></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre du film</th>
                <th>Catégorie</th>
                <th>Tags</th>
                <th>Participants</th>
                <th>Description</th>
                <?php if ($is_logged_in): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <?php
                if ($is_logged_in) {
                    $colspan = 7;
                } else {
                    $colspan = 6;
                }
                ?>
                <tr>
                    <td colspan="<?= $colspan ?>">Aucun film trouvé dans la base.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <?php
                    if (!empty($p['nom_categ'])) {
                        $categ_label = $p['nom_categ'];
                    } else {
                        $categ_label = 'Non catégorisé';
                    }
                    $prod_id = (int) $p['id_produit'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id_produit']) ?></td>
                        <td><strong><?= htmlspecialchars($p['nom_produit']) ?></strong></td>
                        <td><?= htmlspecialchars($categ_label) ?></td>
                        <td>
                            <?php
                            if (!empty($tags_by_product[$prod_id])) {
                                foreach ($tags_by_product[$prod_id] as $tag_name) {
                                    echo '<span class="tag-badge">' . htmlspecialchars($tag_name) . '</span> ';
                                }
                            } else {
                                echo '<span class="tag-empty">Aucun</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if (!empty($participations_by_product[$prod_id])) {
                                foreach ($participations_by_product[$prod_id] as $part_label) {
                                    echo '<span class="tag-badge">' . htmlspecialchars($part_label) . '</span> ';
                                }
                            } else {
                                echo '<span class="tag-empty">Aucun</span>';
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($p['desc_produit']) ?></td>
                        <?php if ($is_logged_in): ?>
                            <td>
                                <a class="action cart-add" href="../cart/AddCartController.php?id=<?= $prod_id ?>">+ Panier</a>
                                <?php if ($is_admin): ?>
                                    <a class="action" href="UpdateProductController.php?id=<?= $prod_id ?>">Modifier</a>
                                    <a class="action delete" href="DeleteProductController.php?id=<?= $prod_id ?>" onclick="return confirm('Confirmer la suppression de ce film ?');">Supprimer</a>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
