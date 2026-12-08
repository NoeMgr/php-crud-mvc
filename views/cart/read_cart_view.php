<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon panier</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_logged_in): ?>

        <h1>Mon panier</h1>

        <?php if (empty($cart_lines)): ?>
            <div class="message">Votre panier est vide.</div>
            <p><a href="../product/ReadProductController.php" class="btn">Parcourir la liste des films</a></p>
        <?php else: ?>
            <p>
                Nombre total d'articles disponibles : <strong><?= (int) $total_articles ?></strong>
            </p>
            <p>
                <a href="../product/ReadProductController.php" class="btn">+ Ajouter d'autres films</a>
                <a href="DeleteCartController.php?clear=1" class="action delete" style="margin-left: 12px;" onclick="return confirm('Vider entièrement votre panier ?');">Vider le panier</a>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre du film</th>
                        <th>Catégorie</th>
                        <th>Quantité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_lines as $line): ?>
                        <tr>
                            <td><?= (int) $line['id_produit'] ?></td>
                            <td>
                                <?php if ($line['disponible']): ?>
                                    <strong><?= htmlspecialchars($line['nom_produit']) ?></strong>
                                <?php else: ?>
                                    <span class="tag-empty"><?= htmlspecialchars($line['nom_produit']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($line['nom_categ']) ?></td>
                            <td><strong><?= (int) $line['quantity'] ?></strong></td>
                            <td>
                                <?php if ($line['disponible']): ?>
                                    <a class="action" href="UpdateCartController.php?id=<?= (int) $line['id_produit'] ?>">Modifier quantité</a>
                                <?php endif; ?>
                                <a class="action delete" href="DeleteCartController.php?id=<?= (int) $line['id_produit'] ?>" onclick="return confirm('Retirer cet article du panier ?');">Retirer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php else: ?>
        <div class="message error">Accès réservé aux utilisateurs connectés.</div>
    <?php endif; ?>

</body>
</html>
