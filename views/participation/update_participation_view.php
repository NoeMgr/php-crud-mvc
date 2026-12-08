<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une participation</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>

    <?php include __DIR__ . '/../nav.php'; ?>

    <?php if ($is_admin): ?>

        <h1>Modifier une participation</h1>

        <?php if (!$participation): ?>
            <div class="message error">Participation introuvable.</div>
        <?php else: ?>

            <?php if ($mode == "modif"): ?>
                <div class="message">Modification effectuée avec succès !</div>
            <?php elseif ($mode == "doublon"): ?>
                <div class="message error">Cette participation existe déjà pour ce film.</div>
            <?php endif; ?>

            <form action="UpdateParticipationController.php?id_prod=<?= $id_prod ?>&amp;id_role=<?= $id_role ?>&amp;id_pers=<?= $id_pers ?>" method="POST">
                <label for="fk_produit">Film</label>
                <select id="fk_produit" name="fk_produit" required>
                    <?php
                    while ($ligne = $resultats_produits->fetch()) {
                        if ($ligne->id_produit == $participation['fk_produit']) {
                            $selected = " selected";
                        } else {
                            $selected = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne->id_produit) . "'" . $selected . ">" . htmlspecialchars($ligne->nom_produit) . "</option>";
                    }
                    ?>
                </select>

                <label for="fk_pers">Personne</label>
                <select id="fk_pers" name="fk_pers" required>
                    <?php
                    while ($ligne = $resultats_personnes->fetch()) {
                        if ($ligne->id_pers == $participation['fk_pers']) {
                            $selected = " selected";
                        } else {
                            $selected = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne->id_pers) . "'" . $selected . ">" . htmlspecialchars($ligne->prenom_pers . " " . $ligne->nom_pers) . "</option>";
                    }
                    ?>
                </select>

                <label for="fk_role">Rôle</label>
                <select id="fk_role" name="fk_role" required>
                    <?php
                    while ($ligne = $resultats_roles->fetch()) {
                        if ($ligne->id_role == $participation['fk_role']) {
                            $selected = " selected";
                        } else {
                            $selected = "";
                        }
                        echo "<option value='" . htmlspecialchars($ligne->id_role) . "'" . $selected . ">" . htmlspecialchars($ligne->nom_role) . "</option>";
                    }
                    ?>
                </select>

                <input type="submit" value="Enregistrer les modifications" />
            </form>

        <?php endif; ?>

        <p><a href="ReadParticipationController.php" class="back-link">&larr; Retour à la liste des participations</a></p>

    <?php else: ?>
        <div class="message error">Accès réservé aux administrateurs.</div>
    <?php endif; ?>

</body>
</html>
