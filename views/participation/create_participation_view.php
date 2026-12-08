<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une participation</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Ajouter une participation au casting</h1>

        <?php
        if ($mode == "ajout") {
            echo "<div class='message'>Participation enregistrée avec succès !</div>";
        } elseif ($mode == "doublon") {
            echo "<div class='message error'>Cette participation existe déjà pour ce film.</div>";
        }
        ?>

        <form action="" method="POST">
            <label for="fk_produit">Film</label>
            <select id="fk_produit" name="fk_produit" required>
                <?php
                while ($ligne = $resultats_produits->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne->id_produit) . "'>" . htmlspecialchars($ligne->nom_produit) . "</option>";
                }
                ?>
            </select>

            <label for="fk_pers">Personne</label>
            <select id="fk_pers" name="fk_pers" required>
                <?php
                while ($ligne = $resultats_personnes->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne->id_pers) . "'>" . htmlspecialchars($ligne->prenom_pers . " " . $ligne->nom_pers) . "</option>";
                }
                ?>
            </select>

            <label for="fk_role">Rôle</label>
            <select id="fk_role" name="fk_role" required>
                <?php
                while ($ligne = $resultats_roles->fetch()) {
                    echo "<option value='" . htmlspecialchars($ligne->id_role) . "'>" . htmlspecialchars($ligne->nom_role) . "</option>";
                }
                ?>
            </select>

            <input type="submit" value="Ajouter la participation" />
        </form>

        <p><a href="ReadParticipationController.php" class="back-link">&larr; Retour à la liste des participations</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
