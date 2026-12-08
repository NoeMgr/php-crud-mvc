<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Liste des utilisateurs</h1>
        <p><a href="CreateUserController.php" class="btn">+ Ajouter un utilisateur</a></p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom d'utilisateur</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="4">Aucun utilisateur trouvé dans la base.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <?php
                        if (!empty($u['role_name'])) {
                            $role_label = $u['role_name'];
                        } else {
                            $role_label = 'Non défini';
                        }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id']) ?></td>
                            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                            <td><?= htmlspecialchars($role_label) ?></td>
                            <td>
                                <a class="action" href="UpdateUserController.php?id=<?= (int) $u['id'] ?>">Modifier</a>
                                <?php if ((int) $u['id'] !== $session_user_id): ?>
                                    <a class="action delete" href="DeleteUserController.php?id=<?= (int) $u['id'] ?>"
                                        onclick="return confirm('Confirmer la suppression de cet utilisateur ?');">Supprimer</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>

</html>