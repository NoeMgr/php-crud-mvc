<nav class="nav-bar">
    <a href="../../index.php">Accueil</a>
    <a href="../product/ReadProductController.php">Films</a>
    <a href="../category/ReadCategoryController.php">Catégories</a>
    <a href="../person/ReadPersonController.php">Personnes</a>
    <a href="../role/ReadRoleController.php">Rôles</a>
    <a href="../tag/ReadTagController.php">Tags</a>
    <a href="../participation/ReadParticipationController.php">Participations</a>
    <?php if ($is_admin): ?>
        <a href="../user/ReadUserController.php">Utilisateurs</a>
    <?php endif; ?>

    <div class="nav-auth">
        <?php if ($is_logged_in): ?>
            <a href="../cart/ReadCartController.php" class="nav-cart">Panier</a>
            <span class="nav-user">Connecté : <strong><?= htmlspecialchars($session_username) ?></strong>
                (<?= htmlspecialchars($session_role) ?>)</span>
            <a href="../auth/LogoutController.php" class="nav-logout">Déconnexion</a>
        <?php else: ?>
            <a href="../auth/LoginController.php">Connexion</a>
            <a href="../auth/RegisterController.php">Inscription</a>
        <?php endif; ?>
    </div>
</nav>