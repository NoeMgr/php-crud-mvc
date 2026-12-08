<?php include_once __DIR__ . '/config/session.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil — Gestion crud_mvc</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <nav class="nav-bar">
        <a href="index.php">Accueil</a>
        <a href="controllers/product/ReadProductController.php">Films</a>
        <a href="controllers/category/ReadCategoryController.php">Catégories</a>
        <a href="controllers/person/ReadPersonController.php">Personnes</a>
        <a href="controllers/role/ReadRoleController.php">Rôles</a>
        <a href="controllers/tag/ReadTagController.php">Tags</a>
        <a href="controllers/participation/ReadParticipationController.php">Participations</a>
        <?php if ($is_admin): ?>
            <a href="controllers/user/ReadUserController.php">Utilisateurs</a>
        <?php endif; ?>

        <div class="nav-auth">
            <?php if ($is_logged_in): ?>
                <a href="controllers/cart/ReadCartController.php" class="nav-cart">Panier</a>
                <span class="nav-user">Connecté : <strong><?= htmlspecialchars($session_username) ?></strong>
                    (<?= htmlspecialchars($session_role) ?>)</span>
                <a href="controllers/auth/LogoutController.php" class="nav-logout">Déconnexion</a>
            <?php else: ?>
                <a href="controllers/auth/LoginController.php">Connexion</a>
                <a href="controllers/auth/RegisterController.php">Inscription</a>
            <?php endif; ?>
        </div>
    </nav>

    <h1>Accueil</h1>

    <table>
        <thead>
            <tr>
                <th>Section</th>
                <th>Table SQL</th>
                <th>Actions rapides</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Films</strong></td>
                <td><code>produit</code>, <code>ass_prod_tag</code></td>
                <td>
                    <a class="action" href="controllers/product/ReadProductController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/product/CreateProductController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td><strong>Catégories</strong></td>
                <td><code>categorie</code></td>
                <td>
                    <a class="action" href="controllers/category/ReadCategoryController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/category/CreateCategoryController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td><strong>Personnes</strong></td>
                <td><code>personne</code></td>
                <td>
                    <a class="action" href="controllers/person/ReadPersonController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/person/CreatePersonController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td><strong>Rôles</strong></td>
                <td><code>role</code></td>
                <td>
                    <a class="action" href="controllers/role/ReadRoleController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/role/CreateRoleController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td><strong>Tags</strong></td>
                <td><code>tag</code></td>
                <td>
                    <a class="action" href="controllers/tag/ReadTagController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/tag/CreateTagController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td><strong>Participations</strong></td>
                <td><code>participation</code></td>
                <td>
                    <a class="action" href="controllers/participation/ReadParticipationController.php">Voir la liste</a>
                    <?php if ($is_admin): ?>
                        <a class="action" href="controllers/participation/CreateParticipationController.php">+ Ajouter</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php if ($is_admin): ?>
                <tr>
                    <td><strong>Utilisateurs</strong></td>
                    <td><code>users</code>, <code>roles</code></td>
                    <td>
                        <a class="action" href="controllers/user/ReadUserController.php">Voir la liste</a>
                        <a class="action" href="controllers/user/CreateUserController.php">+ Ajouter</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>